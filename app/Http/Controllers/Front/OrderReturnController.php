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
        // 1. Validasi Keamanan: Pastikan ini pesanan miliknya dan statusnya completed
        if ($order->user_id !== Auth::id() || $order->status !== 'completed') {
            abort(403, 'Akses ditolak atau pesanan belum selesai.');
        }

        // 2. Cegah Retur Ganda
        if ($order->orderReturn) {
            return back()->with('error', 'Anda sudah mengajukan retur untuk pesanan ini.');
        }

        // 3. Validasi Limitasi Waktu (Maksimal 3 Hari dari waktu delivered_at)
        if ($order->shipment && $order->shipment->delivered_at) {
            $deliveredAt = Carbon::parse($order->shipment->delivered_at);
            if (now()->diffInDays($deliveredAt) > 3) {
                return back()->with('error', 'Batas waktu pengajuan retur (3 hari) telah habis.');
            }
        } else {
            return back()->with('error', 'Data pengiriman tidak valid.');
        }

        // 4. Validasi Form (Maksimal 20MB, format gambar atau video mp4)
        $request->validate([
            'reason' => 'required|string|min:10',
            'proof_file' => 'required|file|mimes:jpeg,png,jpg,mp4|max:20480', 
        ]);

        // 5. Simpan File Bukti
        $proofPath = $request->file('proof_file')->store('returns', 'public');

        // 6. Simpan ke Database
        OrderReturn::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'reason' => $request->reason,
            'proof_file' => $proofPath,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Pengajuan retur berhasil dikirim. Menunggu konfirmasi Admin.');
    }
}