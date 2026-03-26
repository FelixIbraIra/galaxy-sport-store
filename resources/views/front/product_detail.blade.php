@extends('layouts.front')
@section('title', $product->name)

@section('content')

{{-- =========================================================
     1. FORCE CSS (Font & Scrollbar)
   ========================================================= --}}
@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<style>
    /* Paksa Font */
    .font-montserrat { font-family: 'Montserrat', sans-serif !important; }
    .font-roboto { font-family: 'Roboto', sans-serif !important; }
    body { font-family: 'Roboto', sans-serif; }

    /* HILANGKAN SCROLLBAR (Desktop & Mobile) */
    .hide-scroll {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
    .hide-scroll::-webkit-scrollbar {
        display: none !important; /* Chrome, Safari, Opera */
    }
</style>
@endpush

{{-- AlpineJS --}}
<div class="container mx-auto px-4 py-6" 
     x-data="{ 
        activeImage: '{{ asset('storage/' . $product->thumbnail) }}',
        selectedVariant: null,
        variantStocks: {{ $product->variants->pluck('stock', 'id')->toJson() }},
        get currentStock() {
            return this.selectedVariant ? this.variantStocks[this.selectedVariant] : {{ $product->variants->sum('stock') }};
        }
     }">
    {{-- =========================================================
         2. BREADCRUMB LIVEWIRE FILTER
       ========================================================= --}}
    <nav class="text-xs mb-4 text-gray-500 font-roboto flex items-center flex-wrap gap-1">
        <a href="/" class="hover:text-black transition flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-3 h-3">
                <path fill-rule="evenodd" d="M9.293 2.293a1 1 0 011.414 0l7 7A1 1 0 0117 11h-1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-3a1 1 0 00-1-1H9a1 1 0 00-1 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-6H3a1 1 0 01-.707-1.707l7-7z" clip-rule="evenodd" />
            </svg>
            Home
        </a> 
        <span class="text-gray-300">/</span>

        {{-- @php
            $currentCategory = $product->categories->first();
        @endphp --}}

        @if($currentCategory)
            {{-- A. JIKA PUNYA INDUK (Parent) --}}
            @if($currentCategory->parent)
                {{-- Link ke Induk Murni --}}
                <a href="{{ route('category.detail', $currentCategory->parent->slug) }}" class="hover:text-black transition">
                    {{ $currentCategory->parent->name }}
                </a>
                <span class="text-gray-300">/</span>
                
                {{-- Link ke Anak (TAPI Redirect ke Induk + Filter Livewire) --}}
                {{-- Link ke Anak (Redirect ke Induk + Filter Livewire) --}}
                <a href="{{ route('category.detail', $currentCategory->parent->slug) }}?subcategory={{ $currentCategory->slug }}" 
                class="hover:text-black transition font-bold ">
                    {{ $currentCategory->name }}
                </a>

            {{-- B. JIKA TIDAK PUNYA INDUK (Dia adalah Induk) --}}
            @else
                <a href="{{ route('category.detail', $currentCategory->slug) }}" class="hover:text-black transition font-bold text-galaxy-gold">
                    {{ $currentCategory->name }}
                </a>
            @endif
        @else
            <a href="/#katalog" class="hover:text-black transition">Shop</a>
        @endif
        
        <span class="text-gray-300">/</span>
        <span class="text-black font-medium truncate max-w-[150px] md:max-w-xs ">
            {{ $product->name }}
        </span>
    </nav>

    {{-- LAYOUT UTAMA --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        
        {{-- BAGIAN KIRI: GALERI --}}
        <div class="lg:col-span-7 flex flex-col-reverse lg:flex-row gap-4 h-fit">
            
            {{-- THUMBNAIL LIST (Scrollbar Hilang) --}}
            <div class="hide-scroll flex lg:flex-col gap-3 w-full lg:w-24 shrink-0 overflow-x-auto lg:overflow-y-auto max-h-[500px]">
                
                {{-- 1. FOTO UTAMA (Dari Kolom Thumbnail) --}}
                <div class="shrink-0 w-16 h-16 lg:w-20 lg:h-20 aspect-square rounded-lg overflow-hidden cursor-pointer border transition-all"
                     :class="activeImage === '{{ asset('storage/' . $product->thumbnail) }}' ? 'border-black ring-1 ring-black' : 'border-gray-200 hover:border-gray-400'"
                     @mouseover="activeImage = '{{ asset('storage/' . $product->thumbnail) }}'"
                     @click="activeImage = '{{ asset('storage/' . $product->thumbnail) }}'">
                    <img src="{{ asset('storage/' . $product->thumbnail) }}" class="w-full h-full object-cover">
                </div>

                {{-- 2. LOOP GALERI (Dengan Cek Duplikat) --}}
                @foreach($product->images as $img)
                    {{-- CEK: Jangan tampilkan jika gambarnya SAMA dengan thumbnail utama --}}
                    @if($img->image_path !== $product->thumbnail)
                    <div class="shrink-0 w-16 h-16 lg:w-20 lg:h-20 aspect-square rounded-lg overflow-hidden cursor-pointer border transition-all"
                         :class="activeImage === '{{ asset('storage/' . $img->image_path) }}' ? 'border-black ring-1 ring-black' : 'border-gray-200 hover:border-gray-400'"
                         @mouseover="activeImage = '{{ asset('storage/' . $img->image_path) }}'"
                         @click="activeImage = '{{ asset('storage/' . $img->image_path) }}'">
                        <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover">
                    </div>
                    @endif
                @endforeach
            </div>

            {{-- GAMBAR BESAR --}}
            <div class="flex-1 aspect-square bg-gray-50 rounded-xl overflow-hidden relative group cursor-zoom-in">
                <img x-bind:src="activeImage" 
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-125 origin-center" 
                     alt="{{ $product->name }}">
            </div>
        </div>

        {{-- BAGIAN KANAN: INFO PRODUK --}}
        <div class="lg:col-span-5 flex flex-col">
            
            <h1 class="font-montserrat text-3xl lg:text-4xl font-extrabold text-gray-900 mb-2 leading-tight">
                {{ $product->name }}
            </h1>
            
            {{-- Tag Kategori Lainnya (Tampilkan selain kategori yang sedang aktif) --}}
            <div class="flex flex-wrap gap-2 mt-2 mb-2">
                @foreach($product->categories as $category)
                    {{-- 👇 LOGIKA BARU: Jangan tampilkan kategori yang sedang aktif di URL agar tidak dobel --}}
                    @if($currentCategory && $category->id !== $currentCategory->id)
                        <span class="px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full dark:bg-blue-900 dark:text-blue-300">
                            <a href="{{ route('category.detail', $category->parent ? $category->parent->slug : $category->slug) }}{{ $category->parent ? '?subcategory=' . $category->slug : '' }}">
                                {{ $category->name }}
                            </a>
                        </span>
                    @endif
                @endforeach
            </div>
            
            <div class="flex items-center gap-3 mb-4 text-sm font-roboto">
                {{-- 👇 LOGIKA BARU: Gunakan $currentCategory agar konsisten dengan Breadcrumb --}}
                <span class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded text-xs font-bold uppercase tracking-wider">
                    {{ $currentCategory ? $currentCategory->name : 'Sport' }}
                </span>
                @if($product->variants->sum('stock') > 0)
                    <template x-if="currentStock > 5">
                        <span class="text-green-600 font-bold flex items-center text-xs">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5"></span> Ready Stock
                        </span>
                    </template>

                    <template x-if="currentStock > 0 && currentStock <= 5">
                        <span class="text-yellow-600 font-bold flex items-center text-xs">
                            <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full mr-1.5"></span> Running Low
                        </span>
                    </template>

                    <template x-if="currentStock <= 0">
                        <span class="text-red-600 font-bold flex items-center text-xs">
                            <span class="w-1.5 h-1.5 bg-red-500 rounded-full mr-1.5"></span> Out of Stock
                        </span>
                    </template>
                @else
                    <span class="text-red-600 font-bold flex items-center text-xs">
                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full mr-1.5"></span> Out of Stock
                    </span>
                @endif
            </div>
            
            <div class="text-3xl font-bold text-gray-900 mb-6 pb-6 border-b border-gray-100 font-montserrat">
                Rp {{ number_format($product->base_price, 0, ',', '.') }}
            </div>

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <div class="mb-6 font-roboto">
                    <div class="flex justify-between items-center mb-2">
                        <label class="font-bold text-sm text-gray-900">Select Size</label>
                        <span class="text-xs text-gray-400 cursor-pointer hover:text-black"> <a href=""> Size Guide </a></span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->variants as $variant)
                            @php $isOOS = $variant->stock <= 0; @endphp
                            <label class="relative cursor-pointer">
                                <input type="radio" name="product_variant_id" value="{{ $variant->id }}" class="peer sr-only" {{ $isOOS ? 'disabled' : '' }} x-model="selectedVariant">
                                <div class="w-16 h-10 flex items-center justify-center border border-gray-200 rounded-md text-sm font-bold transition-all
                                            {{ $isOOS ? 'bg-gray-50 text-gray-300 line-through' : 'hover:border-black peer-checked:bg-black peer-checked:text-white peer-checked:border-green-500' }}">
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

                <div class="mb-4 font-roboto">
                    <h3 class="font-bold text-sm mb-1">Description</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        {{ $product->description ?? 'Deskripsi produk belum tersedia.' }}
                    </p>
                </div>

                <div class="flex gap-3 font-montserrat">
                    <div class="w-16">
                        <input type="number" name="quantity" value="1" min="1" 
                               class="w-full h-full text-center border border-gray-300 rounded-lg font-bold text-lg focus:ring-black focus:border-black">
                    </div>
                    <button type="submit" 
                            class="flex-1 bg-galaxy-gold text-black py-4 rounded-lg font-bold text-lg hover:bg-black hover:text-white transition duration-300 shadow-lg uppercase tracking-wider">
                        Add to Cart
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Related Products --}}
@if(isset($relatedProducts) && $relatedProducts->count() > 0)
<div class="container mx-auto px-4 mt-6 mb-12">
    <h3 class="font-montserrat font-bold text-xl mb-4">You Might Also Like</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($relatedProducts as $related)
                <a href="{{ route('product.detail', ['slug' => $related->slug, 'category' => $currentCategory->slug]) }}" class="group block bg-white border border-gray-100 rounded-xl p-3 hover:shadow-md transition">   
                 <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden mb-3">
                    <img src="{{ asset('storage/' . $related->thumbnail) }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                </div>
                <h4 class="font-roboto font-bold text-sm text-center truncate text-gray-900 md:text-center">{{ $related->name }}</h4>
                <p class="font-montserrat text-galaxy-gold font-bold text-center text-sm md:text-center">Rp {{ number_format($related->base_price) }}</p>
                <button class="w-full mt-3 md:w-full px-6 py-2 rounded-full border border-black bg-white text-black text-xs md:text-sm font-bold uppercase tracking-wider hover:bg-black hover:text-white transition duration-300">
                    Buy Now
                </button>
            </a>
        @endforeach
    </div>
</div>
@endif

@endsection