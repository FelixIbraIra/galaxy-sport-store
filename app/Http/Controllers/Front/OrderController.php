<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // 1. Menampilkan Daftar Pesanan Saya (History)
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('front.orders.index', compact('orders'));
    }

    // 2. Menampilkan Detail Pesanan (Invoice & Tempat Bayar)
    public function show($id)
    {
        // Cari order milik user yang sedang login
        $order = Order::where('user_id', Auth::id())
            ->where('id', $id)
            ->with('items.productVariant.product') // Load relasi item & produk
            ->firstOrFail();

        return view('front.orders.show', compact('order'));
    }
}