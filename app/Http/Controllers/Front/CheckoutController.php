<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;

use App\Models\Address;


class CheckoutController extends Controller
{
public function index()
    {
        $user = Auth::user();

        // UBAH DARI ->firstOrFail() MENJADI ->first(), agar tidak langsung 404
        // Cek apakah user punya keranjang
        $cart = Cart::with('items.productVariant.product')
                    ->where('user_id', $user->id)
                    ->first();

        // LOGIKA PENYELAMAT:
        // Jika keranjang tidak ditemukan (null) ATAU itemnya kosong...
        if (!$cart || $cart->items->isEmpty()) {
            // ...Tendang balik ke halaman Home dengan pesan error
            return redirect()->route('home');
            // ->with('error', 'Keranjangmu masih kosong. Yuk belanja dulu!');
        }

        // Ambil daftar alamat user
        $addresses = $user->addresses; 

        return view('front.checkout', compact('cart', 'addresses'));
    }
    public function store(Request $request)
    {
        // 1. Validasi Alamat yang dipilih
        $request->validate([
            'address_id' => 'required|exists:addresses,id',
        ]);

        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->with('items.productVariant')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong');
        }

        // 2. Mulai Transaksi Database
        DB::beginTransaction();

        try {
            // Ambil data alamat lengkap untuk snapshot
            $address     = Address::findOrFail($request->address_id);
            $fullAddress = "{$address->receiver_name} | {$address->phone} | {$address->address_detail}, Kec. {$address->district}, Kota {$address->city}, {$address->postal_code}";

            // Hitung Subtotal
            $subtotal = $cart->items->sum(function($item) {
                return $item->quantity * $item->price;
            });

            // 3. Buat Data Order
            $order = Order::create([
                'user_id' => $user->id,
                'address_snapshot' => $fullAddress,
                'shipping_cost' => 0, // Nanti diupdate jika pakai API Ongkir
                'subtotal' => $subtotal,
                'total_amount' => $subtotal, // subtotal + shipping_cost
                'status' => 'pending',
            ]);

            // 4. Pindahkan Item ke Order Items & Kurangi Stok
            foreach ($cart->items as $item) {
                $variant = $item->productVariant;

                // Cek stok sekali lagi (Double Check)
                if ($variant->stock < $item->quantity) {
                    throw new \Exception("Stok {$variant->sku} tidak mencukupi.");
                }

                // Simpan ke order_items
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_variant_id' => $item->product_variant_id,
                    'weight' => $variant->weight,
                    'quantity' => $item->quantity,
                    'price' => $item->price, // Snapshot harga dari cart
                ]);

                // KURANGI STOK VARIANT
                $variant->decrement('stock', $item->quantity);
            }

            // 5. Hapus Keranjang setelah berhasil jadi Order
            $cart->delete();

            DB::commit();

            // Redirect ke halaman pembayaran atau detail order
            return redirect()->route('orders.show', $order->id)->with('success', 'Order berhasil dibuat! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }
    }

}