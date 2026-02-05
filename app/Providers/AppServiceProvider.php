<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Order;
use App\Observers\OrderObserver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Events\Authenticated;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Dengar Event 'Authenticated' (Saat User Berhasil Login)
        Event::listen(Authenticated::class, function ($event) {
            $this->mergeCartAfterLogin($event->user);
        });
        Order::observe(OrderObserver::class);
    }

    /**
     * Logika Penggabungan Keranjang (Merge Cart)
     */
    protected function mergeCartAfterLogin($user)
    {
        $sessionId = Session::getId();

        // 2. Cari Keranjang Tamu (Guest)
        $guestCart = Cart::where('session_id', $sessionId)
                         ->whereNull('user_id')
                         ->first();

        if ($guestCart) {
            // 3. Cari apakah user sudah punya keranjang di akunnya (Database)
            $userCart = Cart::where('user_id', $user->id)->first();

            if ($userCart) {
                // KASUS A: User sudah punya keranjang lama di database
                foreach ($guestCart->items as $item) {
                    // Cek apakah produk dengan size yang sama sudah ada di keranjang user?
                    $existingItem = $userCart->items()
                        ->where('product_variant_id', $item->product_variant_id)
                        ->first();

                    if ($existingItem) {
                        // Jika sudah ada, tambahkan jumlahnya saja
                        $existingItem->increment('quantity', $item->quantity);
                        $item->delete(); // Hapus item di keranjang tamu
                    } else {
                        // Jika belum ada, pindahkan item ke keranjang user
                        $item->update(['cart_id' => $userCart->id]);
                    }
                }
                // Hapus keranjang tamu karena datanya sudah dipindah semua
                $guestCart->delete();
            } else {
                // KASUS B: User belum punya keranjang sama sekali di database
                // Langsung klaim keranjang tamu menjadi milik user
                $guestCart->update(['user_id' => $user->id]);
            }
        }
    }
}