<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class CourierController extends Controller
{
    // 1. Tampilkan Dashboard Kurir (Dengan Fitur Pencarian)
    public function dashboard(Request $request)
    {
        if (Auth::user()->role !== 'courier') abort(403, 'Akses Ditolak.');

        $search = $request->query('search');

        // Mulai merakit Query
        $query = Shipment::with(['order.user', 'order.items.productVariant.product'])
            ->where('courier_id', Auth::id())
            ->whereHas('order', function($q) {
                $q->where('status', 'on_delivery');
            });

        // Jika kurir mengetikkan sesuatu di kotak pencarian
        if ($search) {
            $query->where(function($subQuery) use ($search) {
                // Cari berdasarkan Nomor Resi
                $subQuery->where('tracking_number', 'like', '%' . $search . '%')
                         // ATAU Cari berdasarkan Nama Pembeli di tabel users (lewat order)
                         ->orWhereHas('order.user', function($userQuery) use ($search) {
                             $userQuery->where('name', 'like', '%' . $search . '%');
                         });
            });
        }

        $shipments = $query->latest()->get();

        return view('front.courier_dashboard', compact('shipments', 'search'));
    }

    // 2. Proses Konfirmasi Selesai
    public function completeDelivery(Request $request, Shipment $shipment)
    {
        if ($shipment->courier_id !== Auth::id()) abort(403);

        $request->validate([
            'proof_of_delivery' => 'required|image|mimes:jpeg,png,jpg|max:10120',
            'delivery_notes'    => 'required|string|min:5',
        ]);

        // LOGIKA KOMPRESI GAMBAR (Pengganti store biasa)
        $file = $request->file('proof_of_delivery');
        $filename = 'proofs/' . Str::random(40) . '.webp'; // Paksa jadi WebP agar ringan
        
        // 1. Inisialisasi Image Manager
        $manager = new ImageManager(new Driver());
        
        // 2. Baca file aslinya
        $image = $manager->read($file->getRealPath());
        
        // 3. Perkecil ukuran (Maksimal lebar 800px, proporsional)
        $image->scale(width: 800);
        
        // 4. Ubah ke wujud WebP dengan kualitas 75%
        $encodedImage = $image->toWebp(75);
        
        // 5. Simpan ke Storage
        Storage::disk('public')->put($filename, $encodedImage->toString());
        $proofPath = $filename;

        // Update Shipment
        $shipment->update([
            'proof_of_delivery' => $proofPath,
            'delivery_notes'    => $request->delivery_notes,
            'delivered_at'      => now(),
        ]);

        $shipment->order->update([
            'status' => 'completed'
        ]);

        return redirect()->back()->with('success', 'Pengiriman Resi ' . $shipment->tracking_number . ' Berhasil Diselesaikan!');
    }
}