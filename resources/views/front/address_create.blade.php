@extends('layouts.front') 
@section('title', isset($address) ? 'Edit Address' : 'New Address')

@section('content')
<div class="container mx-auto px-4 py-12 min-h-screen bg-gray-50">
    <div class="max-w-3xl mx-auto bg-white p-8 md:p-12 shadow-sm rounded-3xl border border-gray-100">
        
        <div class="mb-8">
            <h1 class="font-montserrat text-3xl font-extrabold text-galaxy-black uppercase">
                {{ isset($address) ? 'Edit Address' : 'New Shipping Address' }}
            </h1>
            <p class="text-gray-500 mt-2">Make sure all details are accurate for smooth delivery.</p>
        </div>

        {{-- Form dinamis: Kalau ada $address berarti UPDATE, kalau tidak berarti STORE --}}
        <form action="{{ isset($address) ? route('address.update', $address->id) : route('address.store') }}" method="POST">
            @csrf
            @if(isset($address))
                @method('PUT')
            @endif
            
            {{-- Input rahasia penanda dari mana user berasal --}}
            <input type="hidden" name="from" value="{{ $from ?? 'checkout' }}">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block font-bold text-sm text-gray-700 mb-2">Receiver Name</label>
                    <input type="text" name="receiver_name" value="{{ old('receiver_name', $address->receiver_name ?? '') }}" 
                           class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl focus:ring-black focus:border-black transition" 
                           placeholder="e.g. Felix" required>
                </div>
                <div>
                    <label class="block font-bold text-sm text-gray-700 mb-2">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $address->phone ?? '') }}" 
                           class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl focus:ring-black focus:border-black transition" 
                           placeholder="0812..." required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block font-bold text-sm text-gray-700 mb-2">Full Address Detail</label>
                <textarea name="address_detail" rows="3" 
                          class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl focus:ring-black focus:border-black transition" 
                          placeholder="Street name, building, house number..." required>{{ old('address_detail', $address->address_detail ?? '') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div>
                    <label class="block font-bold text-sm text-gray-700 mb-2">District (Kecamatan)</label>
                    <input type="text" name="district" value="{{ old('district', $address->district ?? '') }}" 
                           class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl focus:ring-black focus:border-black transition" 
                           placeholder="e.g. Kebayoran Baru" required>
                </div>
                <div>
                    <label class="block font-bold text-sm text-gray-700 mb-2">City/Regency</label>
                    <input type="text" name="city" value="{{ old('city', $address->city ?? '') }}" 
                           class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl focus:ring-black focus:border-black transition" 
                           placeholder="e.g. South Jakarta" required>
                </div>
                <div>
                    <label class="block font-bold text-sm text-gray-700 mb-2">Postal Code</label>
                    <input type="text" name="postal_code" value="{{ old('postal_code', $address->postal_code ?? '') }}" 
                           class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl focus:ring-black focus:border-black transition" 
                           placeholder="12345" required>
                </div>
            </div>

            {{-- Checkbox Default --}}
            <div class="mb-8 flex items-center gap-3 bg-gray-50 p-4 rounded-xl border border-gray-100">
                <input type="checkbox" name="is_default" id="is_default" value="1" 
                       class="w-5 h-5 text-black bg-white border-gray-300 rounded focus:ring-black cursor-pointer"
                       {{ old('is_default', $address->is_default ?? false) ? 'checked' : '' }}>
                <label for="is_default" class="font-bold text-gray-700 cursor-pointer">Set as Default Shipping Address</label>
            </div>

            <div class="flex flex-col-reverse md:flex-row justify-end gap-4">
                <a href="{{ ($from ?? 'checkout') === 'profile' ? route('profile.edit') : route('checkout.index') }}" 
                   class="px-8 py-4 text-center rounded-full font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 transition">
                    Cancel
                </a>
                <button type="submit" class="px-8 py-4 bg-galaxy-black text-white rounded-full font-bold hover:bg-galaxy-gold hover:text-black transition shadow-lg transform hover:-translate-y-1">
                    {{ isset($address) ? 'SAVE CHANGES' : 'SAVE ADDRESS' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection