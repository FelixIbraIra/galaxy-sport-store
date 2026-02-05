<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Notification;

class PaymentCallbackController extends Controller
{
    public function receive()
    {
        // 1. Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        // 2. Baca Notifikasi dari Midtrans
        try {
            $notification = new Notification();

            $transactionStatus = $notification->transaction_status;
            $type = $notification->payment_type;
            $orderId = $notification->order_id;
            $fraud = $notification->fraud_status;

            // Hapus prefix 'TRX-' kalau ada, untuk dapat ID murni
            // Contoh: TRX-6-173... -> Kita butuh ID order aslinya (misal: ambil dari database logic atau parsing)
            // Tapi karena kita simpan order berdasarkan ID, kita perlu hati-hati.
            // Trik: Di OrderController kita kirim 'TRX-' . $order->id . '-' . time()
            // Maka kita cari order yang cocok, atau lebih aman kita cari by ID kalau formatnya konsisten.
            // UNTUK KALI INI: Kita coba cari order berdasarkan ID yang kita kirim. 
            // Karena $notification->order_id itu string panjang, kita perlu logika ekstra jika mau strict.
            // TAPI, agar simpel: Kita cari order yang statusnya 'pending' dan ID-nya terkandung di string order_id Midtrans?
            // ATAU LEBIH BAIK: Kita explode string-nya.
            
            // Format order_id kita: TRX-{id}-{timestamp}
            // Jadi kita pecah stringnya
            $parts = explode('-', $orderId); 
            // $parts[0] = 'TRX'
            // $parts[1] = ID Order Asli (Misal: 6)
            $realOrderId = $parts[1];

            $order = Order::findOrFail($realOrderId);

            // 3. Logika Update Status Berdasarkan Laporan Midtrans
            if ($transactionStatus == 'capture') {
                if ($type == 'credit_card') {
                    if ($fraud == 'challenge') {
                        $order->update(['status' => 'pending']);
                    } else {
                        $order->update(['status' => 'paid']);
                    }
                }
            } else if ($transactionStatus == 'settlement') {
                // INI YANG PALING PENTING (Transfer Bank, QRIS, dll masuk sini)
                $order->update(['status' => 'paid']);
            } else if ($transactionStatus == 'pending') {
                $order->update(['status' => 'pending']);
            } else if ($transactionStatus == 'deny') {
                $order->update(['status' => 'cancelled']);
            } else if ($transactionStatus == 'expire') {
                $order->update(['status' => 'cancelled']);
            } else if ($transactionStatus == 'cancel') {
                $order->update(['status' => 'cancelled']);
            }

            return response()->json(['message' => 'Callback received successfully']);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Callback failed', 'error' => $e->getMessage()], 500);
        }
    }
}