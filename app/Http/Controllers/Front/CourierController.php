<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;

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
        // Pastikan kurir hanya bisa menyelesaikan tugasnya sendiri
        if ($shipment->courier_id !== Auth::id()) abort(403);

        $request->validate([
            'proof_of_delivery' => 'required|image|mimes:jpeg,png,jpg|max:10120', // Maks 5MB
            'delivery_notes'    => 'required|string|min:5',
        ]);

        // Simpan Foto Bukti
        $proofPath = $request->file('proof_of_delivery')->store('proofs', 'public');

        // Update Shipment (Jam sampai, foto, dan catatan)
        $shipment->update([
            'proof_of_delivery' => $proofPath,
            'delivery_notes'    => $request->delivery_notes,
            'delivered_at'      => now(),
        ]);

        // UBAH STATUS ORDER MENJADI COMPLETED
        $shipment->order->update([
            'status' => 'completed'
        ]);

        return redirect()->back()->with('success', 'Pengiriman Resi ' . $shipment->tracking_number . ' Berhasil Diselesaikan!');
    }
}