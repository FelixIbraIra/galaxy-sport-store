@extends('layouts.front')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="container mx-auto px-4 py-2 min-h-screen">
    
    {{-- Breadcrumb Kecil --}}
    {{-- <nav class="text-xs mb-6 text-gray-500">
        <a href="/" class="hover:text-galaxy-gold">Home</a> / 
        <span class="text-galaxy-black font-bold">Shopping Cart</span>
    </nav> --}}

    <h1 class="font-serif text-3xl md:text-4xl font-bold mb-8 text-galaxy-black">Shopping Cart</h1>

    @if($cartItems->isEmpty())
        {{-- TAMPILAN KOSONG --}}
        <div class="text-center py-20 bg-white rounded-2xl border border-dashed border-gray-300">
            <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
            </div>
            <h2 class="font-serif text-2xl font-bold text-gray-800 mb-2">Your cart is empty</h2>
            <p class="text-gray-500 mb-6">Looks like you haven't added anything yet.</p>
            <a href="{{ route('home') }}" class="inline-block bg-galaxy-black text-white px-8 py-3 rounded-full font-bold text-sm hover:bg-galaxy-gold hover:text-black transition duration-300">
                Start Shopping
            </a>
        </div>
    @else
        {{-- TAMPILAN ISI (SPLIT VIEW) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            {{-- FORM RAHASIA UNTUK CHECKOUT SEBAGIAN --}}
            <form action="{{ route('checkout.index') }}" method="GET" id="checkout-form" hidden ></form>
            
            {{-- KOLOM KIRI: DAFTAR ITEM (Mengambil 2 Bagian) --}}
            <div class="bg-gray-50 lg:col-span-2 space-y-6 rounded-2xl p-6 border border-gray-200">
                
                {{-- Header Tabel & Tombol Pilih Semua --}}
                <div class="flex justify-between items-center pb-4 border-b border-gray-200 mb-2">
                    <label class="flex items-center gap-3 cursor-pointer group ">
                        <input type="checkbox" id="select-all" checked
                               class="w-5 h-5 rounded border-gray-300 text-galaxy-black focus:ring-galaxy-gold cursor-pointer transition"
                               onchange="toggleAllCheckboxes(this)">
                        <span class="text-sm font-bold text-galaxy-black group-hover:text-galaxy-gold transition">Pilih Semua</span>
                    </label>
                    <div class="hidden md:block text-xs font-bold text-gray-400 uppercase tracking-wider pr-12">
                        Total Harga
                    </div>
                </div>

                {{-- Loop Item Cart --}}
                @foreach($cartItems as $item)
                <div class="flex flex-col md:flex-row gap-6 items-start md:items-center pb-6 border-b border-gray-400 last:border-0">
                    {{-- 0. Checkbox Item --}}
                    <div class="flex items-center h-full">
                        <input type="checkbox" name="selected_items[]" value="{{ $item->id }}" form="checkout-form" 
                               class="item-checkbox w-5 h-5 rounded border-gray-300 text-galaxy-black focus:ring-galaxy-gold cursor-pointer transition"
                               data-price="{{ $item->price * $item->quantity }}" onchange="calculateCartTotal()" checked>
                    </div>
                    {{-- 1. Gambar Produk --}}
                    <a href="{{ route('product.detail', $item->productVariant->product->slug) }}" class="shrink-0">
                        <div class="w-24 h-24 bg-white-100 rounded-xl overflow-hidden border border-gray-200">
                            <img src="{{ asset('storage/' . $item->productVariant->product->thumbnail) }}" 
                                 class="w-full h-full object-cover">
                        </div>
                    </a>

                    {{-- 2. Detail Produk --}}
                    <div class="flex-1">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h3 class="font-bold text-lg text-galaxy-black">
                                    <a href="{{ route('product.detail', $item->productVariant->product->slug) }}" class="hover:text-galaxy-gold transition">
                                        {{ $item->productVariant->product->name }}
                                    </a>
                                </h3>
                                <p class="text-sm text-gray-500">{{ $item->productVariant->product->categories->first()->name ?? 'Sport' }}</p>
                            </div>
                            
                            {{-- Tombol Hapus (Mobile: Pindah ke atas kanan) --}}
                            <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="md:hidden">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-500 p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </form>
                        </div>

                        {{-- Harga Satuan --}}
                        <div class="text-sm text-gray-500 mb-4">
                            Size: <span class="font-bold text-black">{{ $item->productVariant->size }}</span> 
                            <span class="mx-2">|</span> 
                            Rp {{ number_format($item->price) }}
                        </div>

                        {{-- Baris Bawah: Quantity & Subtotal --}}
                        <div class="flex justify-between items-center">
                            
                            {{-- LOGIKA TOMBOL QUANTITY (+/-) --}}
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center border border-gray-300 rounded-full px-2 py-1">
                                @csrf @method('PATCH')
                                
                                {{-- Tombol Kurang (-) --}}
                                <button type="button" 
                                        onclick="this.parentNode.querySelector('input[type=number]').stepDown(); this.form.submit()"
                                        class="w-8 h-8 rounded-full flex items-center justify-center text-gray-500 hover:bg-gray-100 transition">
                                    −
                                </button>

                                {{-- Input Angka (Readonly agar user pakai tombol) --}}
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" readonly
                                       class="w-10 text-center rounded p-0 text-sm font-bold focus:ring-0">

                                {{-- Tombol Tambah (+) --}}
                                <button type="button" 
                                        onclick="this.parentNode.querySelector('input[type=number]').stepUp(); this.form.submit()"
                                        class="w-8 h-8 rounded-full flex items-center justify-center text-gray-500 hover:bg-gray-100 transition">
                                    +
                                </button>
                            </form>

                            {{-- Subtotal per Item (Hidden di Mobile) --}}
                            <div class="hidden md:block font-bold text-lg text-galaxy-black">
                                Rp {{ number_format($item->price * $item->quantity) }}
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Hapus (Desktop) --}}
                    <div class="hidden md:block pl-6">
                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-gray-300 hover:text-red-500 transition tooltip" title="Remove Item">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- KOLOM KANAN: ORDER SUMMARY (Sticky) --}}
            <div class="lg:col-span-1">
                <div class="bg-gray-50 p-6 rounded-2xl sticky top-24 border border-gray-200">
                    <h2 class="font-serif text-xl font-bold mb-6 text-galaxy-black">Order Summary</h2>
                    
                    <div class="space-y-4 mb-6 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal (semua produk)</span>
                            <span>Rp {{ number_format($total) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Shipping</span>
                            <span>Calculated at checkout</span>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-4 mb-8">
                        <div class="flex justify-between items-end">
                            <span class="font-bold text-lg">Total</span>
                            <span id="cart-total" class="font-bold text-2xl text-galaxy-black">Rp {{ number_format($total) }}</span>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Include Taxes</p>
                    </div>

                    @auth
                        <button type="submit" form="checkout-form" class="block w-full bg-galaxy-gold text-galaxy-black text-center py-4 rounded-full font-bold uppercase tracking-wide hover:bg-black hover:text-white transition duration-300 shadow-lg shadow-yellow-500/20">
                            Checkout Selected
                        </button>
                    @else
                        {{-- Tombol Register --}}
                        <a href="{{ route('register', ['from' => 'cart']) }}" class="block w-full bg-galaxy-black text-white text-center py-4 rounded-full font-bold uppercase tracking-wide hover:bg-gray-800 transition">
                            Register to Checkout
                        </a>
                        
                        {{-- Link Login --}}
                        <div class="mt-4 text-center">
                            <span class="text-sm text-gray-500">Already have an account?</span>
                            <a href="{{ route('login', ['from' => 'cart']) }}" class="text-sm font-bold text-galaxy-black hover:text-galaxy-gold underline transition ml-1">
                                Log in here
                            </a>
                        </div>
                    @endauth

                    {{-- <div class="mt-6 flex justify-center gap-4 opacity-50 grayscale">
                        Ikon Pembayaran Dummy
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" class="h-4">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-4">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" class="h-4">
                    </div> --}}
                </div>
            </div>

        </div>
    @endif
</div>
<script>
    // Fungsi 1: Saat kotak "Pilih Semua" diklik
    function toggleAllCheckboxes(source) {
        let checkboxes = document.querySelectorAll('.item-checkbox');
        checkboxes.forEach(function(box) {
            box.checked = source.checked; // Samakan semua kotak dengan kotak Pilih Semua
        });
        calculateCartTotal(); // Hitung ulang total harganya
    }

    // Fungsi 2: Hitung Total (dan Sinkronisasi Pilih Semua)
    function calculateCartTotal() {
        let total = 0;
        let allCheckboxes = document.querySelectorAll('.item-checkbox');
        let checkedBoxes = document.querySelectorAll('.item-checkbox:checked');
        let selectAllBox = document.getElementById('select-all');
        
        // Hitung harga dari yang dicentang
        checkedBoxes.forEach(function(box) {
            total += parseInt(box.getAttribute('data-price'));
        });

        // Format angka ke format Rupiah
        let formattedTotal = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        
        // Update tampilan teks Total
        if(document.getElementById('cart-total')) {
            document.getElementById('cart-total').innerText = formattedTotal;
        }

        // LOGIKA SINKRONISASI: Jika jumlah yang dicentang sama dengan total barang, centang "Pilih Semua"
        if(selectAllBox) {
            selectAllBox.checked = (allCheckboxes.length === checkedBoxes.length && allCheckboxes.length > 0);
        }
    }
</script>
@endsection