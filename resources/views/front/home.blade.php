@extends('layouts.front')

@section('content')

{{-- =========================================================
     0. SETUP FONT & STYLE KHUSUS
   ========================================================= --}}
@push('styles')
{{-- Font Montserrat & Roboto --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
    /* Font Global */
    body, h1, h2, h3, h4, h5, h6, p, a, span, button {
        font-family: 'Roboto', sans-serif !important;
    }
    
    /* Utility Class: Sembunyikan Scrollbar saat Swipe di HP */
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
</style>
@endpush

{{-- =========================================================
     1. HERO BANNER (CAROUSEL)
   ========================================================= --}}
@if($banner->count() > 0)
<section class="relative overflow-hidden h-[400px] md:h-[550px] top-0 group" id="hero-carousel">
    <div id="carousel-track" class="flex transition-transform duration-700 ease-out h-full">
        @foreach($banner as $item)
        <div class="w-full flex-shrink-0 relative h-full flex items-center">
            {{-- Background Image --}}
            <div class="absolute inset-0 bg-cover bg-center" 
                 style="background-image: url('{{ asset('storage/' . $item->image) }}');">
                <div class="absolute inset-0 bg-black/40"></div>
            </div>
            
            {{-- Konten Teks --}}
            <div class="container mx-auto px-6 relative z-10 text-center text-white mt-10 md:mt-20">
                @if($item->subtitle)
                    <p class="text-galaxy-gold font-bold tracking-[0.2em] uppercase mb-2 md:mb-4 text-sm md:text-base animate-fade-in-up" style="font-family: Roboto">
                        {{ $item->subtitle }}
                    </p>
                @endif
                <h1 class="text-4xl md:text-7xl font-extrabold mb-4 md:mb-8 leading-tight drop-shadow-lg animate-fade-in-up delay-100" style="font-family: 'Montserrat', sans-serif !important;">
                    {{ $item->title }}
                </h1>
                @if($item->button_url)
                <a href="{{ $item->button_url }}" 
                   class="inline-block bg-white text-black font-bold px-6 py-3 md:px-10 md:py-4 text-sm md:text-base rounded-full hover:bg-galaxy-gold transition duration-300 transform hover:-translate-y-1 shadow-xl animate-fade-in-up delay-200">
                    {{ $item->button_text }}
                </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    {{-- Navigasi (Hanya muncul di Desktop biar HP bersih) --}}
    <button onclick="prevSlide()" class="hidden md:block absolute left-4 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white text-white hover:text-black p-3 rounded-full backdrop-blur-sm transition opacity-0 group-hover:opacity-100">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
    </button>
    <button onclick="nextSlide()" class="hidden md:block absolute right-4 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white text-white hover:text-black p-3 rounded-full backdrop-blur-sm transition opacity-0 group-hover:opacity-100">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
    </button>
</section>
@endif

{{-- =========================================================
     2. STORE BRIEF & MAPS
   ========================================================= --}}
<section class="container mx-auto relative z-20 -mt-10 px-4">
    <div class="grid grid-cols-1 md:grid-cols-2 shadow-2xl rounded-xl overflow-hidden">
        {{-- Kiri: Brand --}}
        <div class="px-6 py-8 md:px-10 md:py-12 bg-white flex flex-col justify-center items-start border-b md:border-b-0 md:border-r border-gray-100">
            <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 leading-tight mb-2" style="font-family: 'Montserrat', sans-serif !important;">
                GALAXY <br> <span class="text-galaxy-gold">SPORT</span>
            </h1>
            <p class="text-gray-500 mb-6 font-medium text-sm md:text-base">Your ultimate destination for premium sports gear.</p>
            <a href="#katalog" class="inline-flex items-center gap-2 bg-black text-white px-6 py-3 md:px-8 md:py-3 rounded-full font-bold text-sm md:text-base hover:bg-galaxy-gold hover:text-black transition duration-300">
                SHOP NOW
            </a>
        </div>
        {{-- Kanan: About --}}
        <div class="px-6 py-8 md:px-10 md:py-12 bg-gray-50 flex flex-col justify-center">
            <h3 class="text-lg md:text-xl font-bold uppercase tracking-widest text-gray-400 mb-2 md:mb-4">About Us</h3>
            <p class="text-gray-600 leading-relaxed text-sm md:text-lg">
                Galaxy Sport Store menyediakan perlengkapan olahraga original terbaik. Dari sepatu lari hingga jersey tim favoritmu, kami memastikan performa dan gaya berpadu sempurna.
            </p>
        </div>
    </div>
</section>

{{-- =========================================================
     3. GRID KATEGORI (SWIPE MODE DI MOBILE)
   ========================================================= --}}
<section class="container mx-auto px-4 mt-16 md:mt-20">
    <div class="flex items-center justify-between mb-6 md:mb-8">
        <h2 class="text-2xl md:text-4xl font-extrabold text-gray-900" style="font-family: 'Montserrat', sans-serif !important;">
            Shop by Category
        </h2>
        {{-- Indikator Geser (Cuma muncul di HP) --}}
        <span class="text-xs text-gray-400 md:hidden animate-pulse">Swipe →</span>
    </div>

    {{-- Container dengan overflow-x-auto (Scroll Samping) --}}
    <div class="flex md:grid md:grid-cols-4 gap-4 overflow-x-auto no-scrollbar pb-4 md:pb-0 snap-x snap-mandatory">
        @php
            $categoriesList = [
                ['name' => 'Football', 'slug' => 'football', 'img' => 'cat-football.jpg'],
                ['name' => 'Running', 'slug' => 'running', 'img' => 'cat-running.jpg'],
                ['name' => 'Basketball', 'slug' => 'basketball', 'img' => 'cat-basketball.jpg'],
                ['name' => 'Futsal', 'slug' => 'futsal', 'img' => 'cat-futsal.jpg'],
            ];
        @endphp

        @foreach($categoriesList as $cat)
        {{-- Item Kategori --}}
        <a href="{{ route('category.detail', $cat['slug']) }}" 
           class="flex-shrink-0 w-[80%] md:w-auto snap-center group relative h-[250px] md:h-[300px] rounded-2xl overflow-hidden shadow-lg border border-gray-100">
            <img src="{{ asset('assets/images/' . $cat['img']) }}" 
                 alt="{{ $cat['name'] }}" 
                 class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-90"></div>
            <div class="absolute bottom-6 left-6">
                <h3 class="text-xl md:text-2xl font-bold text-white uppercase italic">{{ $cat['name'] }}</h3>
                <span class="text-galaxy-gold text-xs md:text-sm font-semibold inline-block mt-2">
                    Shop Collection →
                </span>
            </div>
        </a>
        @endforeach
        
        {{-- Spacer kosong di kanan biar enak di-swipe di HP --}}
        <div class="w-4 flex-shrink-0 md:hidden"></div>
    </div>
</section>

{{-- =========================================================
     4. NEW ARRIVALS (LAYOUT SHOPEE DI MOBILE)
   ========================================================= --}}
<section id="katalog" class="container mx-auto px-4 py-16 md:py-20">
    <div class="flex justify-between items-end mb-8 md:mb-10">
        <div>
            <span class="text-galaxy-gold font-bold tracking-wider uppercase text-xs md:text-sm">Fresh Drops</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-1 md:mt-2" style="font-family: 'Montserrat', sans-serif !important;">
                New Arrivals
            </h2>
        </div>
        <a href="/category/football" class="group text-gray-500 hover:text-black font-semibold transition text-sm md:text-base">
            See All <span class="hidden md:inline">Products</span>
            <span class="inline-block transition-transform group-hover:translate-x-1">→</span>
        </a>
    </div>

    @if($products->count() > 0)
    
        {{-- A. PRODUK UTAMA (TETAP BESAR DI HP) --}}
        @php $mainProduct = $products[0]; @endphp
        <div class="w-full mb-6 md:mb-8">
            <div class="relative w-full bg-gray-100 rounded-2xl md:rounded-3xl overflow-hidden group shadow-md border border-gray-200 flex flex-col md:flex-row h-auto md:h-[450px]">
                
                {{-- Gambar --}}
                <div class="w-full md:w-1/2 h-[250px] md:h-full relative overflow-hidden bg-white">
                     <span class="absolute top-3 left-3 md:top-4 md:left-4 z-10 bg-black text-white text-[10px] md:text-xs font-bold px-3 py-1 md:px-4 md:py-2 rounded-full uppercase tracking-wider">
                        Highlight
                     </span>
                     <img src="{{ asset('storage/' . $mainProduct->thumbnail) }}" 
                          alt="{{ $mainProduct->name }}" 
                          class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-700">
                </div>

                {{-- Teks --}}
                <div class="w-full md:w-1/2 p-6 md:p-12 flex flex-col justify-center bg-white md:bg-gray-50">
                    <p class="text-galaxy-gold font-bold uppercase tracking-widest mb-1 md:mb-2 text-xs md:text-base">New Release</p>
                    <h3 class="text-2xl md:text-5xl font-extrabold text-gray-900 leading-tight mb-2 md:mb-4" style="font-family: 'Montserrat', sans-serif !important;">
                        {{ $mainProduct->name }}
                    </h3>
                    <p class="text-gray-500 mb-4 md:mb-6 text-sm md:text-lg line-clamp-2 md:line-clamp-3">
                        {{ $mainProduct->description }}
                    </p>
                    <div class="flex items-center gap-4 md:gap-6">
                        <p class="text-xl md:text-3xl font-bold text-gray-900">
                            Rp {{ number_format($mainProduct->base_price, 0, ',', '.') }}
                        </p>
                        <a href="{{ route('product.detail', $mainProduct->slug) }}" 
                           class="bg-black text-white px-5 py-2 md:px-8 md:py-3 rounded-full font-bold text-sm md:text-base hover:bg-galaxy-gold hover:text-black transition shadow-lg">
                            Buy Now
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- B. PRODUK LAINNYA (GRID 2 KOLOM DI MOBILE - 4 KOLOM DI LAPTOP) --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6">
            @foreach($products->skip(1) as $product)
            <div class="bg-white border border-gray-100 rounded-xl md:rounded-2xl p-3 md:p-4 flex flex-col hover:shadow-xl transition duration-300 group">
                <a href="{{ route('product.detail', $product->slug) }}">
                    {{-- Gambar --}}
                    <div class="relative w-full aspect-square bg-gray-50 rounded-lg md:rounded-xl overflow-hidden mb-3 md:mb-4">
                         <img src="{{ asset('storage/' . $product->thumbnail) }}" 
                              alt="{{ $product->name }}" 
                              class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>

                    {{-- Info --}}
                    <div>
                        <p class="text-gray-400 text-[10px] md:text-xs font-bold uppercase mb-1">{{ $product->categories->first()->name ?? 'Sport' }}</p>
                        <h4 class="font-bold text-gray-900 text-sm md:text-lg truncate mb-1 md:mb-2">{{ $product->name }}</h4>
                        <p class="font-bold text-galaxy-gold text-sm md:text-xl">Rp {{ number_format($product->base_price, 0, ',', '.') }}</p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

    @else
        <div class="text-center py-20 bg-gray-50 rounded-xl">
            <h3 class="text-xl text-gray-400">Belum ada produk baru.</h3>
        </div>
    @endif
    
    {{-- <div class="mt-12 flex justify-center">
        {{ $products->links() }}
    </div> --}}
</section>

{{-- Script Slider --}}
<script>
    let currentSlide = 0;
    const track = document.getElementById('carousel-track');
    if(track) {
        const slides = track.children;
        const totalSlides = slides.length;
        function updateCarousel() {
            const width = track.offsetWidth;
            track.style.transform = `translateX(-${currentSlide * width}px)`;
        }
        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateCarousel();
        }
        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateCarousel();
        }
        let slideInterval = setInterval(nextSlide, 5000);
        const heroSection = document.getElementById('hero-carousel');
        if(heroSection){
            heroSection.addEventListener('mouseenter', () => clearInterval(slideInterval));
            heroSection.addEventListener('mouseleave', () => slideInterval = setInterval(nextSlide, 5000));
        }
        window.addEventListener('resize', updateCarousel);
    }
</script>

@endsection