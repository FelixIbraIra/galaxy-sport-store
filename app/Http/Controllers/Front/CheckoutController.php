<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;

use App\Models\Address;


class CheckoutController extends Controller
{
public function index(Request $request)
    {
        $user = Auth::user();
        
        // 1. Tangkap ID barang yang dicentang
        $selectedItems = $request->query('selected_items');

        if (!$selectedItems || empty($selectedItems)) {
            return redirect()->route('cart.index')->with('error', 'Pilih minimal satu produk untuk di-checkout.');
        }

        // 2. Ambil keranjang TAPI HANYA barang yang dicentang
        $cart = Cart::with(['items' => function($query) use ($selectedItems) {
            $query->whereIn('id', $selectedItems);
        }, 'items.productVariant.product'])
        ->where('user_id', $user->id)
        ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('home');
        }

        $addresses = $user->addresses; 

        // 3. Kirim juga data $selectedItems ke halaman checkout agar diteruskan ke proses bayar
        return view('front.checkout', compact('cart', 'addresses', 'selectedItems'));
    }
    public function store(Request $request)
    {
        // 1. Validasi Alamat & Barang
        $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'selected_items' => 'required|array|min:1',
        ]);

        $user = Auth::user();
        $selectedItems = $request->selected_items;

        // Ambil keranjang TAPI HANYA barang yang dicentang
        $cart = Cart::where('user_id', $user->id)
            ->with(['items' => function($q) use ($selectedItems) {
                $q->whereIn('id', $selectedItems);
            }, 'items.productVariant'])
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong atau barang tidak valid');
        }

        DB::beginTransaction();

        try {
            $address     = Address::findOrFail($request->address_id);
            $fullAddress = "{$address->receiver_name} | {$address->phone} | {$address->address_detail}, Kec. {$address->district}, Kota {$address->city}, {$address->postal_code}";

            $subtotal = $cart->items->sum(function($item) {
                return $item->quantity * $item->price;
            });

            // Buat Data Order (Persis seperti kodemu sebelumnya)
            $order = Order::create([
                'user_id' => $user->id,
                'address_snapshot' => $fullAddress,
                'shipping_cost' => 0, 
                'subtotal' => $subtotal,
                'total_amount' => $subtotal, 
                'status' => 'pending',
            ]);

            foreach ($cart->items as $item) {
                $variant = $item->productVariant;

                if ($variant->stock < $item->quantity) {
                    throw new \Exception("Stok {$variant->sku} tidak mencukupi.");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_variant_id' => $item->product_variant_id,
                    'weight' => $variant->weight,
                    'quantity' => $item->quantity,
                    'price' => $item->price, 
                ]);

                $variant->decrement('stock', $item->quantity);
            }

            // 👇 5. HAPUS HANYA ITEM YANG DICHECKOUT 👇
            \App\Models\CartItem::whereIn('id', $selectedItems)->delete();

            // Cek apakah keranjang sekarang benar-benar kosong? Jika ya, hapus keranjangnya.
            if ($cart->fresh()->items->count() == 0) {
                $cart->delete();
            }

            DB::commit();

            return redirect()->route('orders.show', $order->id)->with('success', 'Order berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }
    }

}