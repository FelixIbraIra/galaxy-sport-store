@extends('layouts.front')

@section('content')

{{-- 1. HERO BANNER (Sesuai Desain Figma) --}}
{{-- HERO SECTION CAROUSEL --}}
    @if($banner->count() > 0)
    <section class="relative overflow-hidden h-[550px] top-0 group" id="hero-carousel">
        
        {{-- CONTAINER SLIDES --}}
        <div id="carousel-track" class="flex transition-transform duration-700 ease-out h-full">
            @foreach($banner as $banner)
            <div class="w-full flex-shrink-0 relative h-full flex items-center">
                {{-- Background Image --}}
                <div class="absolute inset-0 bg-cover bg-center" 
                     style="background-image: url('{{ asset('storage/' . $banner->image) }}');">
                    <div class="absolute inset-0 bg-black/60"></div>
                </div>
                {{-- Konten Teks --}}
                <div class="container mx-auto mt-40 px-4 relative z-10 text-center md:text-center text-white">
                    @if($banner->subtitle)
                        <p class="text-galaxy-gold font-bold tracking-widest uppercase mb-2 animate-fade-in-up">
                            {{ $banner->subtitle }}
                        </p>
                    @endif

                    <h1 class="font-serif text-5xl md:text-7xl font-bold mb-6 leading-tight animate-fade-in-up delay-1000">
                        {{ $banner->title }}
                    </h1>

                    @if($banner->button_url)
                    <a href="{{ $banner->button_url }}" 
                       class="inline-block bg-galaxy-gold text-black font-bold px-8 py-4 rounded-full hover:bg-white hover:text-black transition duration-300 transform hover:-translate-y-1 animate-fade-in-up delay-200 shadow-lg shadow-yellow-500/20">
                        {{ $banner->button_text }}
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        {{-- TOMBOL NAVIGASI (PREV / NEXT) --}}
        <button onclick="prevSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/50 text-white p-3 rounded-full hover:bg-galaxy-gold hover:text-black transition opacity-0 group-hover:opacity-100">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
            </svg>
        </button>
        <button onclick="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/50 text-white p-3 rounded-full hover:bg-galaxy-gold hover:text-black transition opacity-0 group-hover:opacity-100">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
        </button>

        {{-- INDIKATOR (DOTS) --}}
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-2">
            @foreach($banner as $index => $banner)
            <button onclick="goToSlide({{ $index }})" 
                    class="w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300 carousel-dot" 
                    data-index="{{ $index }}"></button>
            @endforeach
        </div>

    </section>

    @else
        {{-- FALLBACK JIKA KOSONG --}}
        <section class="relative h-[600px] flex items-center text-white mt-[80px] bg-black">
            <div class="container mx-auto px-4 text-center">
                <h1 class="font-serif text-5xl font-bold mb-4">GALAXY SPORT</h1>
                <p class="text-gray-400">Welcome to the future of sport.</p>
            </div>
        </section>
    @endif

<section class="container mx-auto relative z-20">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-1 ">
        <div class="px-10 py-6 bg-galaxy-gray items-center ">
            <h1 class="text-5xl">GALAXY SPORT <br> STORE</h1>
            <button class="inline-block bg-galaxy-gold text-black font-bold px-8 py-2 mt-4 rounded-full hover:bg-black hover:text-white transition duration-300 transform hover:-translate-y-1 animate-fade-in-up delay-200 shadow-lg shadow-yellow-500/20"> <a href="https://maps.app.goo.gl/CMMDcS4KHMKxMw9c6" target="_blank"> MAPS </a></button>
        </div>
        <div class="px-4 py-6 bg-galaxy-gray justify-left ">
            <h1 class="text-5xl">ABOUT</h1>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Autem quidem consectetur enim? Provident placeat doloremque aliquid cupiditate accusamus minima sapiente voluptas reiciendis natus error commodi nemo qui, impedit quibusdam necessitatibus!</p>
        </div>
    </div>
    

</section>

{{-- 2. GRID KATEGORI (4 Kotak Besar) --}}
<section class="container mx-auto px-4 mt-10 relative z-20">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        {{-- nama kategori ini SAMA dengan SLUG di database --}}
        @foreach(['Football', 'Running', 'Basketball', 'Futsal'] as $cat)
        
        {{-- Link ke Slug nya  --}}
        <a href="{{ route('category.detail', Str::slug($cat)) }}" class="bg-white p-6 rounded-xl shadow-lg border-b-4 border-galaxy-gold flex flex-col items-center hover:transform hover:-translate-y-2 transition duration-300 cursor-pointer block">
            <h3 class="font-bold text-galaxy-dark text-xl uppercase">{{ $cat }}</h3>
            <span class="text-xs text-gray-500 mt-1">Explore Collection →</span>
        </a>
        @endforeach
    </div>
</section>

{{-- 3. NEW PRODUCT SECTION --}}
<section id="katalog" class="container mx-auto px-4 py-16">
    <div class="flex justify-between items-end mb-8">
        <h2 class="font-serif text-4xl font-bold text-galaxy-black">New Arrivals</h2>
        <a href="#katalog" class="text-galaxy-bronze font-semibold hover:underline">Lihat Semua</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
        @foreach($products as $product)
        <div class="group bg-white rounded-2xl p-4 shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
            <a href="{{ route('product.detail', $product->slug) }}">
            
            {{-- Gambar Produk (Thumbnail) --}}
            <div class="relative w-full aspect-[4/5] bg-gray-100 rounded-xl overflow-hidden mb-4">
                <img src="{{ asset('storage/' . $product->thumbnail) }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>

            {{-- Info Produk --}}
            <h3 class="font-serif text-lg font-bold text-galaxy-black truncate">{{ $product->name }}</h3>
            <p class="text-gray-500 text-sm mb-3">Sport Series</p>
            
                <div class="flex justify-between items-center" >
                    <p class="font-bold text-galaxy-dark">Rp {{ number_format($product->base_price, 0, ',', '.') }}</p>
                    
                    {{-- Tombol Detail --}}
                    <a href="{{ route('product.detail', $product->slug) }}" 
                        class="bg-galaxy-black text-white px-4 py-2 rounded-full text-sm font-bold hover:bg-galaxy-gold hover:text-black transition">
                        Buy Now
                    </a>
                </div>
            </a>
            </div>
            @endforeach
        </div>
    
    <div class="mt-12">
        {{ $products->links() }}
    </div>
</section>

{{-- SCRIPT LOGIKA SLIDER (Auto Slide 5 Detik) --}}
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('#carousel-track > div');
    const track = document.getElementById('carousel-track');
    const dots = document.querySelectorAll('.carousel-dot');
    const totalSlides = slides.length;

    // Fungsi Update Posisi
    function updateCarousel() {
        const width = track.offsetWidth;
        track.style.transform = `translateX(-${currentSlide * width}px)`;
        
        // Update Dots Active
        dots.forEach(dot => dot.classList.remove('bg-galaxy-gold', 'scale-125'));
        dots.forEach(dot => dot.classList.add('bg-white/50'));
        
        if(dots[currentSlide]) {
            dots[currentSlide].classList.remove('bg-white/50');
            dots[currentSlide].classList.add('bg-galaxy-gold', 'scale-125');
        }
    }

    // Tombol Next
    function nextSlide() {
        currentSlide = (currentSlide + 1) % totalSlides;
        updateCarousel();
    }

    // Tombol Prev
    function prevSlide() {
        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
        updateCarousel();
    }

    // Lompat ke Slide tertentu (Klik Dot)
    function goToSlide(index) {
        currentSlide = index;
        updateCarousel();
    }

    // Auto Slide setiap 5000ms (5 Detik)
    let slideInterval = setInterval(nextSlide, 5000);

    // Pause kalau mouse di atas banner (biar user enak bacanya)
    const heroSection = document.getElementById('hero-carousel');
    if(heroSection){
        heroSection.addEventListener('mouseenter', () => clearInterval(slideInterval));
        heroSection.addEventListener('mouseleave', () => slideInterval = setInterval(nextSlide, 5000));
    }

    // Inisialisasi awal
    updateCarousel();
    
    // Responsive Fix (Kalau layar di resize)
    window.addEventListener('resize', updateCarousel);
</script>
@endsection