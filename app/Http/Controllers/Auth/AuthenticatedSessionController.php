<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Tangkap Session ID (Guest) SEBELUM sistem melakukan login
        $oldSessionId = $request->session()->getId();

        // 2. Lakukan verifikasi email & password (Login)
        $request->authenticate();

       // 3. PANGGIL FUNGSI SULAP KERANJANG DI SINI
        $this->mergeCart($oldSessionId, Auth::user());

        // 4. Hancurkan Session ID lama (Regenerasi keamanan Breeze)
        $request->session()->regenerate();

        // 5. SATPAM PINTAR (LOGIKA REDIRECT KURIR)
        if (Auth::user()->role === 'courier') {
            return redirect()->route('courier.dashboard');
        }

        // 6. SMART REDIRECT PEMBELI (GUEST TO CHECKOUT)
        // Cek apakah user punya keranjang yang ada isinya
        $userCart = Cart::with('items')->where('user_id', Auth::id())->first();
        
        if ($userCart && $userCart->items->count() > 0) {
            // Jika punya barang di keranjang, langsung arahkan ke Checkout!
            return redirect()->route('checkout.index');
        }

        // Jika keranjang kosong, kembalikan ke Home atau halaman yang sebelumnya ingin dituju
        return redirect()->intended(route('home', absolute: false));
    }
    
    

    /**
     * Fungsi Khusus Penggabungan Keranjang
     */
    private function mergeCart($sessionId, $user)
    {
        $guestCart = Cart::where('session_id', $sessionId)
                         ->whereNull('user_id')
                         ->first();

        if ($guestCart) {
            $userCart = Cart::where('user_id', $user->id)->first();

            if ($userCart) {
                // KASUS A: User sudah punya keranjang di database
                foreach ($guestCart->items as $item) {
                    $existingItem = $userCart->items()
                        ->where('product_variant_id', $item->product_variant_id)
                        ->first();

                    if ($existingItem) {
                        $existingItem->increment('quantity', $item->quantity);
                        $item->delete();
                    } else {
                        $item->update(['cart_id' => $userCart->id]);
                    }
                }
                $guestCart->delete();
            } else {
                // KASUS B: User belum punya keranjang sama sekali
                $guestCart->update([
                    'user_id' => $user->id,
                    'session_id' => null
                ]);
            }
        }
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
