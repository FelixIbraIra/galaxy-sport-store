@extends('layouts.front')
@section('title', $product->name)

@section('content')

@push('styles')
<style>
    /* Trik CSS Paling Ampuh Hilangkan Scrollbar */
    .hide-scroll::-webkit-scrollbar {
        display: none;
    }
    .hide-scroll {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
</style>
@endpush

{{-- AlpineJS untuk interaksi galeri --}}
<div class="container mx-auto px-4 py-4" 
     x-data="{ activeImage: '{{ asset('storage/' . $product->thumbnail) }}' }">
    
    {{-- Breadcrumb --}}
    <nav class="text-xs mb-4 text-gray-500">
        <a href="/" class="hover:text-galaxy-gold transition">Home</a> / 
        <a href="{{ route('category.detail', $product->categories->first()->slug) }}" class="hover:text-galaxy-gold transition font-bold">
            {{ $product->categories->first()->name ?? 'Sport' }}
        </a> / 
        <span class="text-galaxy-black">{{ $product->name }}</span>
    </nav>

    {{-- LAYOUT UTAMA --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        
        {{-- BAGIAN KIRI: GALERI (7 Kolom) --}}
        <div class="lg:col-span-7 flex flex-col-reverse lg:flex-row gap-4 h-fit">
            
            {{-- 1. THUMBNAIL LIST --}}
            {{-- FIX SCROLLBAR: Class 'hide-scroll' akan menghilangkan batang scroll --}}
            {{-- FIX ZOOM: max-h-[500px] membatasi tinggi agar tidak melar --}}
            <div class="flex lg:flex-col gap-3 w-full lg:w-20 shrink-0 overflow-x-auto lg:overflow-y-auto max-h-[500px] hide-scroll">
                
                {{-- FIX DOUBLE: Saya HAPUS bagian thumbnail manual disini. Cukup pakai Loop di bawah --}}
                
                @foreach($product->images as $img)
                <div class="shrink-0 w-16 h-16 lg:w-20 lg:h-20 aspect-square rounded-lg overflow-hidden cursor-pointer border transition-all"
                     :class="activeImage === '{{ asset('storage/' . $img->image_path) }}' ? 'border-galaxy-black ring-1 ring-galaxy-black' : 'border-gray-200 hover:border-gray-400'"
                     @mouseover="activeImage = '{{ asset('storage/' . $img->image_path) }}'"
                     @click="activeImage = '{{ asset('storage/' . $img->image_path) }}'">
                    <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover">
                </div>
                @endforeach
            </div>

            {{-- 2. GAMBAR UTAMA BESAR --}}
            <div class="flex-1 aspect-square bg-gray-50 rounded-xl overflow-hidden relative group cursor-zoom-in">
                <img x-bind:src="activeImage" 
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-125 origin-center" 
                     alt="{{ $product->name }}">
            </div>
        </div>

        {{-- BAGIAN KANAN: INFO PRODUK (5 Kolom) --}}
        <div class="lg:col-span-5 flex flex-col">
            
            <h1 class="font-serif text-3xl font-bold text-galaxy-black mb-2 leading-tight">
                {{ $product->name }}
            </h1>
            
            <div class="flex items-center gap-3 mb-4 text-sm">
                <span class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded text-xs font-semibold uppercase tracking-wider">
                    {{ $product->categories->first()->name ?? 'Sport' }}
                </span>
                @if($product->variants->sum('stock') > 0)
                    <span class="text-green-600 font-bold flex items-center text-xs">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5"></span> Ready Stock
                    </span>
                @else
                    <span class="text-red-600 font-bold flex items-center text-xs">
                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full mr-1.5"></span> Out of Stock
                    </span>
                @endif
            </div>
            
            <div class="text-2xl font-bold text-galaxy-black mb-6 pb-4 border-b border-gray-100">
                Rp {{ number_format($product->base_price, 0, ',', '.') }}
            </div>

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                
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
                        <p class="text-red-500 text-sm mt-2 font-bold">Please select a size.</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <h3 class="font-bold text-sm mb-1">Description</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        {{ $product->description ?? 'Deskripsi produk belum tersedia.' }}
                    </p>
                </div>

                <div class="flex gap-3">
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
        </div>
    </div>
</div>

{{-- Related Products --}}
@if(isset($relatedProducts) && $relatedProducts->count() > 0)
{{-- FIX GAP: Menggunakan mt-4 agar nempel, dan hapus border-t --}}
<div class="container mx-auto px-4 mt-4 mb-10">
    <h3 class="font-bold text-lg mb-4">You Might Also Like</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($relatedProducts as $related)
            <a href="{{ route('product.detail', $related->slug) }}" class="group block bg-white p-3 rounded-xl border border-transparent hover:border-gray-200 hover:shadow-sm transition">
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