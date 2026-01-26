<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    // 1. Tampilkan Form Tambah Alamat
    public function create()
    {
        return view('front.address_create');
    }

    // 2. Simpan Alamat ke Database
    public function store(Request $request)
    {
        $request->validate([
            'receiver_name'  => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'address_detail' => 'required|string',
            'city'           => 'required|string',
            'postal_code'    => 'required|string|max:10',
            // Kita skip province_id/city_id dulu (anggap manual text) agar fitur jalan dulu
        ]);

        $user = Auth::user();

        Address::create([
            'user_id'        => $user->id,
            'receiver_name'  => $request->receiver_name,
            'phone'          => $request->phone,
            'address_detail' => $request->address_detail,
            'city'           => $request->city,
            'province_id'    => '0', 
            'city_id'        => '0',
            'postal_code'    => $request->postal_code,
            'is_default'     => true, // Alamat pertama otomatis jadi default
        ]);

        // Setelah simpan, balik lagi ke Checkout biar bisa langsung bayar
        return redirect()->route('checkout.index')->with('success', 'Alamat berhasil ditambahkan!');
    }
}