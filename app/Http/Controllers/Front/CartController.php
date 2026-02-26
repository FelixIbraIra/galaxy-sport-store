<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    // 1. Method Menambah ke Keranjang (Hanya satu method ini saja)
    public function add(Request $request, $productId)
    {
        // PERBAIKAN 1: Sesuaikan nama validasi dengan input 'name' di View
        $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
            'quantity'           => 'required|integer|min:1',
        ]);

        // PERBAIKAN 2: Panggil menggunakan nama yang benar
        $variant = ProductVariant::findOrFail($request->product_variant_id);
        
        // Security Check: Pastikan varian milik produk yang sedang dibuka
        if($variant->product_id != $productId) {
            abort(404);
        }

        // Cek Stok Awal
        if ($variant->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        // Logic Hybrid Cart (User / Guest)
        $user = Auth::user();
        
        if ($user) {
            // Jika user login, HANYA cari berdasarkan user_id
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        } else {
            // Jika GUEST, cari session_id TAPI pastikan user_id-nya NULL
            $sessionId = Session::getId();
            $cart = Cart::firstOrCreate(
                ['session_id' => $sessionId, 'user_id' => null], // Syarat pencarian
                ['is_active' => 1] // Data tambahan saat pertama kali dibuat
            );
        }

        // Masukkan Item ke Cart
        $cartItem = CartItem::where('cart_id', $cart->id)
                            ->where('product_variant_id', $variant->id)
                            ->first();

        if ($cartItem) {
            // Update Quantity
            if ($variant->stock < ($cartItem->quantity + $request->quantity)) {
                 return back()->with('error', 'Stok total melebihi batas tersedia!');
            }
            $cartItem->increment('quantity', $request->quantity);
        } else {
            // Create New Item
            CartItem::create([
                'cart_id'            => $cart->id,
                'product_variant_id' => $variant->id,
                'quantity'           => $request->quantity,
                'price'              => $variant->product->base_price // Snapshot Price
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil masuk keranjang!');
    }

    // 2. Menampilkan Halaman Keranjang
    public function index()
    {
        $cart = $this->getCart();
        
        $cartItems = $cart ? $cart->items()->with(['productVariant.product'])->get() : collect();
        
        $total = $cartItems->sum(function($item) {
            return $item->quantity * $item->price;
        });

        return view('front.cart', compact('cartItems', 'total'));
    }

    // 3. Helper Function
    private function getCart()
    {
        $user = Auth::user();
        
        if ($user) {
            return Cart::where('user_id', $user->id)->first();
        } else {
            $sessionId = Session::getId();
            return Cart::where('session_id', $sessionId)->whereNull('user_id')->first();
        }
    }

    // 4. Update Quantity
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = CartItem::with('productVariant')->findOrFail($id);

        if ($request->quantity > $cartItem->productVariant->stock) {
            return back()->with('error', 'Stok hanya tersedia ' . $cartItem->productVariant->stock . ' item.');
        }

        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    // 5. Hapus Item
    public function remove($id) // Sesuaikan nama dengan route 'remove'
    {
        $cartItem = CartItem::findOrFail($id);
        $cartItem->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}