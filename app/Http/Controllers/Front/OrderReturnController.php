<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OrderReturnController extends Controller
{
    public function store(Request $request, Order $order)
    {
        // 1. Validasi Keamanan (Kepemilikan & Status)
        if ($order->user_id !== Auth::id() || $order->status !== 'completed') {
            abort(403, 'Akses ditolak atau pesanan belum selesai.');
        }

        // 2. Cegah Retur Ganda
        if ($order->orderReturn) {
            return back()->with('error', 'Anda sudah mengajukan retur untuk pesanan ini.');
        }

        // 3. Validasi Limitasi Waktu (Maksimal 3 Hari)
        if ($order->shipment && $order->shipment->delivered_at) {
            $deliveredAt = Carbon::parse($order->shipment->delivered_at);
            if (now()->diffInDays($deliveredAt) > 3) {
                return back()->with('error', 'Batas waktu pengajuan retur (3 hari) telah habis.');
            }
        } else {
            return back()->with('error', 'Data pengiriman tidak valid.');
        }

        // 4. Validasi Form Super Ketat (Array Barang & Array File)
        $request->validate([
            'reason' => 'required|string|min:10',
            'return_items' => 'required|array|min:1', // Minimal pilih 1 barang
            'return_items.*' => 'exists:order_items,id',
            'return_qty' => 'required|array',
            'proof_files' => 'required|array|min:1|max:5', // Minimal 1 file, Maksimal 5 file
            'proof_files.*' => 'file|mimes:jpeg,png,jpg,mp4|max:20480', 
        ], [
            'return_items.required' => 'Anda harus memilih minimal satu produk untuk diretur.',
            'proof_files.max' => 'Anda tidak boleh mengunggah lebih dari 5 file bukti.',
        ]);

        // 5. Verifikasi Kuantitas (Security Check agar user tidak meretur 10 pcs jika hanya beli 2)
        foreach($request->return_items as $itemId) {
            $orderItem = $order->items->where('id', $itemId)->first();
            $requestedQty = $request->return_qty[$itemId] ?? 0;
            
            if($requestedQty < 1 || $requestedQty > $orderItem->quantity) {
                return back()->with('error', 'Jumlah retur tidak valid untuk produk: ' . $orderItem->productVariant->product->name);
            }
        }

        // 6. Proses Upload Multi-File
        $proofPaths = [];
        if ($request->hasFile('proof_files')) {
            foreach ($request->file('proof_files') as $file) {
                // Simpan setiap file dan masukkan path-nya ke dalam array
                $proofPaths[] = $file->store('returns', 'public');
            }
        }

        // 7. Simpan Induk Retur ke Database
        $orderReturn = OrderReturn::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'reason' => $request->reason,
            'proof_file' => $proofPaths, // Otomatis menjadi JSON/Array karena $casts di Model
            'status' => 'pending',
        ]);

        // 8. Simpan Detail Barang yang Diretur
        foreach($request->return_items as $itemId) {
            \App\Models\OrderReturnItem::create([
                'order_return_id' => $orderReturn->id,
                'order_item_id' => $itemId,
                'quantity' => $request->return_qty[$itemId],
            ]);
        }

        return back()->with('success', 'Pengajuan retur berhasil dikirim. Menunggu konfirmasi Admin.');
    }
}