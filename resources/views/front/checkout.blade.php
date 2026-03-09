@extends('layouts.front')
@section('title', 'Checkout')

@section('content')
<div class="container mx-auto px-4 py-8 min-h-screen">
    
    {{-- Breadcrumb --}}
    <nav class="text-xs mb-6 text-gray-500">
        <a href="{{ route('cart.index') }}" class="hover:text-galaxy-gold">Cart</a> / 
        <span class="text-galaxy-black font-bold">Checkout</span>
    </nav>

    <h1 class="font-serif text-3xl md:text-4xl font-bold mb-8 text-galaxy-black">Checkout</h1>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        {{-- Bawa ID barang yang dipilih ke Controller Store --}}
        @foreach($selectedItems as $itemId)
            <input type="hidden" name="selected_items[]" value="{{ $itemId }}">
        @endforeach
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            {{-- KOLOM KIRI: ALAMAT & PENGIRIMAN (2/3 Layar) --}}
            <div class="lg:col-span-2 space-y-8">
                
                {{-- SECTION 1: Shipping Address (With Alpine.js Mobile Dropdown) --}}
                @php
                    // Cari ID alamat default untuk inisialisasi Alpine
                    $defaultAddressId = $addresses->where('is_default', true)->first()->id ?? ($addresses->first()->id ?? '');
                @endphp

                <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm" 
                     x-data="{ 
                        expanded: false, 
                        selectedAddress: '{{ $defaultAddressId }}' 
                     }">
                     
                    <div class="flex justify-between items-center mb-6 border-b border-gray-100 pb-4 md:border-0 md:pb-0">
                        <h2 class="font-serif text-lg md:text-xl font-bold text-galaxy-black">Shipping Info</h2>
                        
                        <div class="flex items-center gap-2 md:gap-4">
                            {{-- Tombol Ubah Alamat (Mobile Only) --}}
                            @if($addresses->count() > 1)
                            <button type="button" @click="expanded = !expanded" 
                                    class="md:hidden text-[10px] font-bold uppercase tracking-wide border border-galaxy-black text-galaxy-black px-2 py-1.5 rounded hover:bg-galaxy-black hover:text-white transition">
                                <span x-text="expanded ? 'CLOSE' : 'CHANGE'"></span>
                            </button>
                            @endif
                            
                            {{-- Link New Address (Sekarang Sejajar di HP & Laptop) --}}
                            <a href="{{ route('address.create', ['from' => 'checkout']) }}" class="text-[10px] md:text-sm font-bold text-galaxy-gold hover:underline whitespace-nowrap">
                                + New Address
                            </a>
                        </div>
                    </div>

                    @if($addresses->isEmpty())
                        {{-- Empty State Alamat --}}
                        <div class="text-center py-8 border-2 border-dashed border-gray-300 rounded-xl bg-gray-50">
                            <p class="text-gray-500 mb-4">Kamu belum memiliki alamat pengiriman.</p>
                            <a href="{{ route('address.create', ['from' => 'checkout']) }}" class="inline-block bg-galaxy-black text-white px-6 py-2 rounded-full font-bold text-sm hover:bg-galaxy-gold hover:text-black transition">
                                Tambah Alamat Sekarang
                            </a>
                        </div>
                    @else

                        {{-- Grid Pilihan Alamat --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($addresses as $address)
                                <label class="relative cursor-pointer group transition-all duration-300"
                                       {{-- LOGIKA ALPINE: Jika tidak expanded DAN bukan yang dipilih = Sembunyikan di Mobile, Muncul di Desktop --}}
                                       :class="!expanded && selectedAddress != '{{ $address->id }}' ? 'hidden md:block' : 'block'">
                                       
                                    {{-- Radio Button Tersembunyi (Terikat ke x-model) --}}
                                    <input type="radio" name="address_id" value="{{ $address->id }}" 
                                           class="peer sr-only" 
                                           x-model="selectedAddress" required>
                                    
                                    {{-- Tampilan Kartu --}}
                                    <div class="h-full p-5 rounded-xl border-2 transition-all duration-200 
                                                border-gray-200 hover:border-gray-400 
                                                peer-checked:border-galaxy-black peer-checked:bg-gray-50 peer-checked:shadow-md">
                                        
                                        {{-- Ikon Centang --}}
                                        <div class="absolute top-4 right-4 opacity-0 peer-checked:opacity-100 text-galaxy-black transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                        </div>

                                        <p class="font-bold text-lg text-galaxy-black mb-1">{{ $address->receiver_name }}</p>
                                        <p class="text-sm text-gray-500 mb-3">{{ $address->phone }}</p>
                                        
                                        <div class="text-xs text-gray-600 leading-relaxed border-t border-gray-200 pt-3 mt-auto">
                                            {{ $address->address_detail }}<br>
                                            {{ $address->city }}, {{ $address->postal_code }}
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- SECTION 2: Delivery Method (Statis Dulu) --}}
                <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <h2 class="font-serif text-xl font-bold text-galaxy-black mb-4">Delivery Method</h2>
                    
                    <label class="flex items-center justify-between p-4 border border-galaxy-black bg-gray-50 rounded-xl cursor-pointer">
                        <div class="flex items-center gap-3">
                            <div class="w-5 h-5 rounded-full border-[6px] border-galaxy-black"></div>
                            <div>
                                <p class="font-bold text-galaxy-black">Standard Delivery</p>
                                <p class="text-xs text-gray-500">Estimasi 3-5 Hari Kerja</p>
                            </div>
                        </div>
                        <span class="font-bold text-green-600">GRATIS (Promo)</span>
                    </label>
                </div>

            </div>

            {{-- KOLOM KANAN: ORDER SUMMARY (Sticky 1/3 Layar) --}}
            <div class="lg:col-span-1">
                <div class="bg-white border border-gray-200 p-6 rounded-2xl shadow-lg sticky top-24">
                    <h2 class="font-serif text-xl font-bold mb-6 text-galaxy-black">Order Summary</h2>
                    
                    {{-- List Item Kecil --}}
                    <div class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                        @foreach($cart->items as $item)
                            <div class="flex gap-4 items-start">
                                <div class="w-14 h-14 bg-gray-100 rounded-md overflow-hidden shrink-0">
                                    <img src="{{ asset('storage/' . $item->productVariant->product->thumbnail) }}" class="w-full h-full object-cover">
                                </div>
                                <div class="text-sm flex-1">
                                    <p class="font-bold text-galaxy-black line-clamp-1">{{ $item->productVariant->product->name }}</p>
                                    <p class="text-gray-500 text-xs mb-1">Size: {{ $item->productVariant->size }} x {{ $item->quantity }}</p>
                                    <p class="font-semibold">Rp {{ number_format($item->price * $item->quantity) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-gray-200 my-4"></div>

                    {{-- Perhitungan Harga --}}
                    @php
                        $subtotal = $cart->items->sum(fn($i) => $i->price * $i->quantity);
                        $shipping = 0; // Hardcode Gratis Ongkir
                        $grandTotal = $subtotal + $shipping;
                    @endphp

                    <div class="space-y-2 mb-6 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($subtotal) }}</span>
                        </div>
                        <div class="flex justify-between text-green-600 font-semibold">
                            <span>Shipping Cost</span>
                            <span>Rp 0 (Free)</span>
                        </div>
                    </div>

                    <div class="border-t border-dashed border-gray-300 pt-4 mb-8">
                        <div class="flex justify-between items-end">
                            <span class="font-bold text-lg text-galaxy-black">Total Amount</span>
                            <span class="font-bold text-2xl text-galaxy-gold">Rp {{ number_format($grandTotal) }}</span>
                        </div>
                    </div>

                    {{-- TOMBOL BAYAR --}}
                    @if($addresses->isEmpty())
                        <button type="button" disabled class="w-full bg-gray-300 text-gray-500 py-4 rounded-full font-bold cursor-not-allowed">
                            Add Address First
                        </button>
                    @else
                        <button type="submit" class="w-full bg-galaxy-black text-white py-4 rounded-full font-bold text-lg hover:bg-galaxy-gold hover:text-black transition duration-300 shadow-lg transform hover:-translate-y-1">
                            CONFIRM ORDER 🔒
                        </button>
                    @endif

                    <p class="text-xs text-gray-400 mt-4 text-center">
                        Secure Payment by Midtrans. Encrypted & Safe.
                    </p>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection