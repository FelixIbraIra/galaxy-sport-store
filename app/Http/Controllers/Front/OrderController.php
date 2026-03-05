<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Snap;

class OrderController extends Controller
{
    public function index()
    {
        // Tambahkan 'orderReturn' ke dalam pemanggilan with()
        $orders = Order::where('user_id', Auth::id())
            ->with(['items.productVariant.product', 'orderReturn']) 
            ->orderBy('created_at', 'desc')
            ->get();

        return view('front.orders.index', compact('orders'));
    }

    public function show($id)
    {
        // 1. Ambil Order
        $order = Order::where('user_id', Auth::id())
            ->where('id', $id)
            ->with('items.productVariant.product')
            ->firstOrFail();
            // dd(config('midtrans.server_key'));

        // 2. Konfigurasi Midtrans (Ambil dari file config yang sudah kita buat)
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        // 3. Siapkan Snap Token (Hanya jika status masih 'pending')
        $snapToken = null;
        if ($order->status == 'pending') {
            // Buat array parameter untuk dikirim ke Midtrans
            $params = [
                'transaction_details' => [
                    'order_id' => 'TRX-' . $order->id . '-' . time(), // ID Unik
                    'gross_amount' => (int) $order->total_amount,
                ],
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                ],
                // 👇 TAMBAHAN PENTING (Batas Waktu 24 jam)
                'expiry' => [
                    'start_time' => date('Y-m-d H:i:s O'), 
                    'unit' => 'hours', 
                    'duration' => 24  
                ],
            ];

            try {
                // Minta Snap Token ke Midtrans
                $snapToken = Snap::getSnapToken($params);
            } catch (\Exception $e) {
                // Jika error (misal koneksi putus), biarkan token null
                $snapToken = null;
                // dd($e->getMessage()); 
            }
        }

        // 4. Kirim Snap Token ke View
        return view('front.orders.show', compact('order', 'snapToken'));
    }
}