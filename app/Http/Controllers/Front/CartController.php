<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    // Menampilkan isi keranjang
    public function index()
    {
        $cart = $this->getCart();
        
        // PERBAIKAN: Gunakan collect() alih-alih []
        $cartItems = $cart ? $cart->items()->with(['productVariant.product'])->get() : collect();
        
        // Gunakan $item->price (karena kita sudah simpan snapshot harga saat store)
        $total = $cartItems->sum(function($item) {
            return $item->quantity * $item->price;
        });

        return view('front.cart', compact('cartItems', 'total'));
    }

    // Logic Add to Cart
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1'
        ]);

        // 1. Cek Stok Dulu!
        $variant = ProductVariant::find($request->product_variant_id);
        if ($variant->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        // 2. Ambil atau Buat Cart
        $cart = $this->getCart(true); // true = create if not exists

        // 3. Cek apakah barang ini sudah ada di cart?
        $existingItem = $cart->items()->where('product_variant_id', $request->product_variant_id)->first();

        if ($existingItem) {
            // Update quantity
            // Cek lagi stok total
            if ($variant->stock < ($existingItem->quantity + $request->quantity)) {
                 return back()->with('error', 'Stok total melebihi batas yang tersedia!');
            }
            $existingItem->increment('quantity', $request->quantity);
        } else {
            // Buat item baru
            // HARGA SNAPSHOT: Disini kita ambil harga SAAT INI dari produk
            // Namun, di ERD kamu, price ada di cart_items. 
            // Opsional: simpan harga sekarang, atau biarkan dinamis sampai checkout.
            // Sesuai prompt "Harga di cart_items adalah SNAPSHOT", kita simpan:
            
            $cart->items()->create([
                'product_variant_id' => $variant->id,
                'quantity' => $request->quantity,
                'price' => $variant->product->base_price // Ambil dari relasi product
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk masuk keranjang!');
    }

    // Helper function untuk mendapatkan Cart aktif (User atau Guest)
    private function getCart($create = false)
    {
        $user = Auth::user();
        
        if ($user) {
            // A. Jika User Login
            $cart = Cart::where('user_id', $user->id)->first();
            
            if (!$cart && $create) {
                $cart = Cart::create([
                    'user_id' => $user->id,
                    'is_active' => true
                ]);
            }
        } else {
            // B. Jika Guest (Pakai Session ID)
            $sessionId = Session::getId();
            $cart = Cart::where('session_id', $sessionId)->whereNull('user_id')->first();
            
            if (!$cart && $create) {
                $cart = Cart::create([
                    'session_id' => $sessionId,
                    'is_active' => true
                ]);
            }
        }

        return $cart;
    }
    public function update(Request $request, $id)
    {
        // 1. Validasi input
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        // 2. Cari item di keranjang
        $cartItem = CartItem::with('productVariant')->findOrFail($id);

        // 3. CEK STOK: Penting! Jangan sampai user beli melebihi stok variant
        if ($request->quantity > $cartItem->productVariant->stock) {
            return back()->with('error', 'Stok hanya tersedia ' . $cartItem->productVariant->stock . ' item.');
        }

        // 4. Update quantity
        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $cartItem = CartItem::findOrFail($id);
        $cartItem->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}