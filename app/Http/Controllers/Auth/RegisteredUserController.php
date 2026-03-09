<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Cart; 
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        // Cari keranjang milik Session ini (Guest)
        $guestCart = Cart::where('session_id', Session::getId())->first();

        // Jika ada keranjang tamu,"akuisisi" jadi milik User Baru
        if ($guestCart) {
            $guestCart->update([
                'user_id' => $user->id,
                'session_id' => null, // Opsional: Kosongkan session_id agar rapi
            ]);
        }

        Auth::login($user);

        // REDIRECT CERDAS BERDASARKAN SUMBER
        if ($request->from === 'cart') {
            return redirect()->route('checkout.index');
        }

        return redirect()->route('home');
    }
}