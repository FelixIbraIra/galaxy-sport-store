<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Session;

class MergeGuestCartToUser
{
    /**
     * Handle the event.
     */
    public function handle(Login $event): void
    {
        $user = $event->user;

        // 1. Ambil session_id LAMA sebelum diregenerasi oleh Breeze
        $oldSessionId = Session::getId(); 

        // 2. Cari Keranjang Guest (yang belum ada user_id-nya)
        $guestCart = Cart::where('session_id', $oldSessionId)
                         ->whereNull('user_id')
                         ->first();

        // Jika Guest tidak punya keranjang, batalkan operasi (selesai)
        if (!$guestCart) {
            return;
        }

        // 3. Cari Keranjang Asli milik User (yang lama)
        $userCart = Cart::firstOrCreate(['user_id' => $user->id]);

        // 4. Proses Penggabungan Isi Keranjang (Item per Item)
        foreach ($guestCart->items as $guestItem) {
            // Cek apakah sepatu/barang ini sudah ada di keranjang User?
            $existingUserItem = CartItem::where('cart_id', $userCart->id)
                                        ->where('product_variant_id', $guestItem->product_variant_id)
                                        ->first();

            if ($existingUserItem) {
                // Jika sudah ada, TAMBAHKAN jumlahnya (Opsi A)
                $existingUserItem->increment('quantity', $guestItem->quantity);
            } else {
                // Jika belum ada, PINDAHKAN barang ini ke keranjang User
                $guestItem->update(['cart_id' => $userCart->id]);
            }
        }

        // 5. Hapus Keranjang Guest yang sudah kosong (Beres-beres)
        $guestCart->delete();
    }
}