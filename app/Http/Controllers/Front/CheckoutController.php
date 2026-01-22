<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // Pastikan user punya keranjang yang aktif
        $cart = Cart::with('items.productVariant.product')
                    ->where('user_id', $user->id)
                    ->firstOrFail();

        // Ambil daftar alamat user
        $addresses = $user->addresses; 

        return view('front.checkout', compact('cart', 'addresses'));
    }
}
