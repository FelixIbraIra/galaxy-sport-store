<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 
use Midtrans\Config;
use Midtrans\Notification;

class PaymentCallbackController extends Controller
{
    public function receive()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        try {
            $notification = new Notification();

            $transactionStatus = $notification->transaction_status;
            $type = $notification->payment_type;
            $orderId = $notification->order_id;
            $fraud = $notification->fraud_status;

            // Ambil ID Asli
            $parts = explode('-', $orderId); 
            $realOrderId = $parts[1];

            $order = Order::findOrFail($realOrderId);

            // 1. KELOMPOK SUKSES (Paid)
            if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
                if ($type == 'credit_card' && $fraud == 'challenge') {
                    $order->update(['status' => 'pending']);
                } else {
                    if ($order->status != 'paid') {
                         $order->update(['status' => 'paid']);
                    }
                }
            } 
            // 2. KELOMPOK PENDING
            else if ($transactionStatus == 'pending') {
                $order->update(['status' => 'pending']);
            } 
            // 3. KELOMPOK GAGAL (Expire, Cancel, Deny)
            else if ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                
                // Ubah status jadi cancelled (biar UI user bener)
                $order->update(['status' => 'cancelled']);

                // 🔥 LOGIKA FLAG ATOMIC (The Silver Bullet) 🔥
                
                // Perintah SQL langsung:
                // "Ubah is_stock_restored jadi 1, TAPI HANYA KALO tadinya 0"
                $affected = DB::table('orders')
                    ->where('id', $order->id)
                    ->where('is_stock_restored', false) // Syarat Mutlak!
                    ->update(['is_stock_restored' => true]);

                // Logika: 
                // Jika Kurir A masuk, dia lihat is_stock_restored = 0. Dia ubah jadi 1. ($affected = 1).
                // Jika Kurir B masuk milidetik kemudian, dia lihat is_stock_restored SUDAH 1. Dia Gagal ubah. ($affected = 0).
                
                if ($affected > 0) {
                    // 🎉 Hanya pemenang yang boleh balikin stok
                    foreach ($order->items as $item) {
                        ProductVariant::where('id', $item->product_variant_id)
                                      ->increment('stock', $item->quantity);
                    }
                }
            }

            return response()->json(['message' => 'Callback received']);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Callback failed', 'error' => $e->getMessage()], 500);
        }
    }
}