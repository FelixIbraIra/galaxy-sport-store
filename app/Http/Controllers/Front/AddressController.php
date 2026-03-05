<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    // 1. Tampilkan Form (Bisa dari Checkout atau Profile)
    public function create(Request $request)
    {
        $from = $request->query('from', 'checkout'); // Default ke checkout jika kosong
        return view('front.address_create', compact('from'));
    }

    // 2. Simpan Alamat Baru
    public function store(Request $request)
    {
        $request->validate([
            'receiver_name'  => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'address_detail' => 'required|string',
            'district'       => 'required|string|max:255', // Validasi Kecamatan
            'city'           => 'required|string',
            'postal_code'    => 'required|string|max:10',
        ]);

        $user = Auth::user();
        
        // Logika Default Address
        $isDefault = $request->has('is_default') || $user->addresses->count() === 0;
        if ($isDefault) {
            // Matikan is_default di alamat lain milik user ini
            Address::where('user_id', $user->id)->update(['is_default' => false]);
        }

        Address::create([
            'user_id'        => $user->id,
            'receiver_name'  => $request->receiver_name,
            'phone'          => $request->phone,
            'address_detail' => $request->address_detail,
            'district'       => $request->district,
            'city'           => $request->city,
            'province_id'    => '0', 
            'city_id'        => '0',
            'postal_code'    => $request->postal_code,
            'is_default'     => $isDefault,
        ]);

        // Arahkan kembali sesuai dari mana user berasal
        return $request->from === 'profile' 
            ? redirect()->route('profile.edit')->with('success', 'Alamat berhasil ditambahkan!') 
            : redirect()->route('checkout.index')->with('success', 'Alamat berhasil ditambahkan!');
    }

    // 3. Tampilkan Form Edit
    public function edit(Request $request, Address $address)
    {
        // Pastikan user hanya bisa mengedit alamatnya sendiri
        if ($address->user_id !== Auth::id()) abort(403);

        $from = $request->query('from', 'profile');
        return view('front.address_create', compact('address', 'from'));
    }

    // 4. Proses Update Alamat
    public function update(Request $request, Address $address)
    {
        if ($address->user_id !== Auth::id()) abort(403);

        $request->validate([
            'receiver_name'  => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'address_detail' => 'required|string',
            'district'       => 'required|string|max:255',
            'city'           => 'required|string',
            'postal_code'    => 'required|string|max:10',
        ]);

        $isDefault = $request->has('is_default');
        if ($isDefault) {
            Address::where('user_id', Auth::id())->where('id', '!=', $address->id)->update(['is_default' => false]);
        } elseif ($address->is_default) {
            // Mencegah user meng-uncheck default jika dia tidak punya alamat default lain
            $isDefault = true; 
        }

        $address->update([
            'receiver_name'  => $request->receiver_name,
            'phone'          => $request->phone,
            'address_detail' => $request->address_detail,
            'district'       => $request->district,
            'city'           => $request->city,
            'postal_code'    => $request->postal_code,
            'is_default'     => $isDefault,
        ]);

        return $request->from === 'checkout' 
            ? redirect()->route('checkout.index')->with('success', 'Alamat berhasil diperbarui!') 
            : redirect()->route('profile.edit')->with('success', 'Alamat berhasil diperbarui!');
    }

    // 5. Hapus Alamat
    public function destroy(Address $address)
    {
        if ($address->user_id !== Auth::id()) abort(403);
        
        $address->delete();

        // Jika alamat yg dihapus adalah default, jadikan alamat pertama (jika ada) sebagai default baru
        if ($address->is_default) {
            $newDefault = Address::where('user_id', Auth::id())->first();
            if ($newDefault) {
                $newDefault->update(['is_default' => true]);
            }
        }

        return redirect()->back()->with('success', 'Alamat berhasil dihapus!');
    }
}