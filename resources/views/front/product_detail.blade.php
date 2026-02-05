@extends('layouts.front')
@section('title', $product->name)

@section('content')

{{-- AlpineJS untuk interaksi galeri --}}
<div class="container mx-auto px-4 py-3" 
     x-data="{ activeImage: '{{ asset('storage/' . $product->thumbnail) }}' }">
    
    {{-- Breadcrumb (Lebih Kecil & Rapat) --}}
    {{-- <nav class="text-xs mb-4 text-gray-500">
        <a href="/" class="hover:text-galaxy-gold transition">Home</a> / 
        <span class="text-galaxy-black font-bold">{{ $product->name }}</span>
    </nav> --}}

    {{-- LAYOUT COMPACT: Grid 12 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        
        {{-- BAGIAN KIRI: GALERI (7 Kolom) --}}
        {{-- Menggunakan Flexbox: Thumbnail (Kiri) + Gambar Utama (Kanan) --}}
        <div class="lg:col-span-7 flex gap-4 h-fit">
            
            {{-- 1. THUMBNAIL VERTIKAL (Samping Kiri) --}}
            <div class="flex flex-col gap-3 w-20 shrink-0">
                {{-- Thumbnail Utama
                <div class="aspect-square rounded-lg overflow-hidden cursor-pointer border transition-all"
                     :class="activeImage === '{{ asset('storage/' . $product->thumbnail) }}' ? 'border-galaxy-black ring-1 ring-galaxy-black' : 'border-gray-200 hover:border-gray-400'"
                     @mouseover="activeImage = '{{ asset('storage/' . $product->thumbnail) }}'">
                    <img src="{{ asset('storage/' . $product->thumbnail) }}" class="w-full h-full object-cover">
                </div> --}}

                {{-- Loop Gambar Lain --}}
                @foreach($product->images as $img)
                <div class="aspect-square rounded-lg overflow-hidden cursor-pointer border transition-all"
                     {{-- Logic Highlight: Jika gambar ini sedang aktif, kasih border hitam --}}
                     :class="activeImage === '{{ asset('storage/' . $img->image_path) }}' ? 'border-galaxy-black ring-1 ring-galaxy-black' : 'border-gray-200 hover:border-gray-400'"
                     {{-- Saat mouse masuk, ganti gambar besar --}}
                     @mouseover="activeImage = '{{ asset('storage/' . $img->image_path) }}'">
                    <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover">
                </div>
                @endforeach
            </div>

            {{-- 2. GAMBAR UTAMA (Kotak / Square) --}}
            <div class="flex-1 aspect-square bg-gray-50 rounded-xl overflow-hidden relative group cursor-zoom-in">
                <img x-bind:src="activeImage" 
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-125 origin-center" 
                     alt="{{ $product->name }}">
            </div>
        </div>

        {{-- BAGIAN KANAN: INFO PRODUK (5 Kolom) --}}
        <div class="lg:col-span-5 flex flex-col">
            
            {{-- Judul Compact --}}
            <h1 class="font-serif text-3xl font-bold text-galaxy-black mb-2 leading-tight">
                {{ $product->name }}
            </h1>
            
            {{-- Kategori & Stok --}}
            <div class="flex items-center gap-3 mb-4 text-sm">
                <span class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded text-xs font-semibold uppercase tracking-wider">
                    {{ $product->categories->first()->name ?? 'Sport' }}
                </span>
                @if($product->variants->sum('stock') > 5)
                    <span class="text-green-600 font-bold flex items-center text-xs">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5"></span> Ready Stock
                    </span>
                @elseif($product->variants->sum('stock') < 5 && $product->variants->sum('stock') > 0)
                    <span class="text-red-600 font-bold flex items-center text-xs">
                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full mr-1.5"></span>  Stock Almost Out
                @endif
            </div>
            
            {{-- Harga --}}
            <div class="text-2xl font-bold text-galaxy-black mb-6 pb-4 border-b border-gray-100">
                Rp {{ number_format($product->base_price, 0, ',', '.') }}
            </div>

            {{-- FORM --}}
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                
                {{-- Pilih Size (Compact) --}}
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <label class="font-bold text-sm text-galaxy-dark">Select Size</label>
                        <span class="text-xs text-gray-400 cursor-pointer hover:text-black">Size Guide</span>
                    </div>
                    
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->variants as $variant)
                            @php $isOOS = $variant->stock <= 0; @endphp
                            <label class="relative cursor-pointer">
                                <input type="radio" name="product_variant_id" value="{{ $variant->id }}" class="peer sr-only" {{ $isOOS ? 'disabled' : '' }}>
                                <div class="w-14 h-10 flex items-center justify-center border border-gray-200 rounded-md text-sm font-bold transition-all
                                            {{ $isOOS ? 'bg-gray-50 text-gray-300 line-through' : 'hover:border-black peer-checked:bg-black peer-checked:text-white peer-checked:border-black' }}">
                                    {{ $variant->size }}
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('product_variant_id')
                        <p class="text-red-500 text-sm mt-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                            Harap pilih ukuran terlebih dahulu.
                        </p>
                    @enderror
                </div>

                {{-- Deskripsi Pendek --}}
                <div class="mb-6">
                    <h3 class="font-bold text-sm mb-1">Description</h3>
                    <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">
                        {{ $product->description ?? 'Deskripsi produk belum tersedia.' }}
                    </p>
                    {{-- <a href="#" class="text-xs font-bold underline mt-1 block">Read More</a> --}}
                </div>

                {{-- Tombol Aksi (Full Width) --}}
                <div class="flex gap-3">
                    {{-- Input Qty Kecil --}}
                    <div class="w-16">
                        <input type="number" name="quantity" value="1" min="1" 
                               class="w-full h-full text-center border border-gray-300 rounded-lg font-bold text-sm focus:ring-black focus:border-black">
                    </div>
                    
                    <button type="submit" 
                            class="flex-1 bg-galaxy-gold text-galaxy-black py-3 rounded-lg font-bold hover:bg-black hover:text-white transition duration-300 shadow-md">
                        ADD TO CART
                    </button>
                </div>
            </form>

            {{-- Jaminan (Icon Kecil) --}}
            {{-- <div class="grid grid-cols-3 gap-2 mt-6 pt-4 border-t border-gray-50">
                <div class="text-center">
                    <span class="block text-lg mb-1">🚚</span>
                    <span class="text-[10px] text-gray-500 font-bold uppercase">Fast Delivery</span>
                </div>
                <div class="text-center">
                    <span class="block text-lg mb-1">🛡️</span>
                    <span class="text-[10px] text-gray-500 font-bold uppercase">Original 100%</span>
                </div>
                <div class="text-center">
                    <span class="block text-lg mb-1">TnC</span>
                    <span class="text-[10px] text-gray-500 font-bold uppercase">Easy Return</span>
                </div>
            </div> --}}

        </div>
    </div>
</div>

{{-- Related Products (Opsional - Di Luar Container Utama biar gak ganggu fokus) --}}
@if(isset($relatedProducts) && $relatedProducts->count() > 0)
<div class="container mx-auto px-4 py-8 bg-gray-50 border-t border-gray-200 mt-8">
    <h3 class="font-bold text-lg mb-4">You Might Also Like</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($relatedProducts as $related)
            <a href="{{ route('product.detail', $related->slug) }}" class="group">
                <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden mb-2">
                    <img src="{{ asset('storage/' . $related->thumbnail) }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                </div>
                <h4 class="font-bold text-sm truncate">{{ $related->name }}</h4>
                <p class="text-gray-500 text-xs">Rp {{ number_format($related->base_price) }}</p>
            </a>
        @endforeach
    </div>
</div>
@endif

@endsection