<div class="min-h-screen bg-white">
    
{{-- LOGIC: MAPPING GAMBAR HEADER UTAMA --}}
    @php
        $headerImage = match($category->slug) {
            'football'   => 'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?q=80&w=2000&auto=format&fit=crop', // Bola (Stadium)
            'futsal'     => 'https://images.genpi.co/resize/1200x675-100/uploads/arsip/normal/2022/06/07/ricardinho-foto-instagramcomricardinho10ofici-hcxp.webp', // Futsal (Indoor)
            'running'    => 'https://images.unsplash.com/photo-1599058945522-28d584b6f0ff?q=80&w=2000&auto=format&fit=crop', // Lari (Track)
            'basketball' => 'https://images.unsplash.com/photo-1519861531473-9200262188bf?q=80&w=2000&auto=format&fit=crop', // Basket (Hoop)
            default      => 'https://images.unsplash.com/photo-1536121752905-02ab90945c26?q=80&w=2000&auto=format&fit=crop'  // Default (Abstract)
        };
    @endphp

    {{-- 1. HERO HEADER (Dinamis dari variabel $headerImage) --}}
    <div class="relative w-full h-[350px] flex items-center justify-center bg-fixed bg-cover bg-center"
         style="background-image: url('{{ $headerImage }}');">
        
        {{-- Overlay Gelap (Supaya tulisan terbaca) --}}
        <div class="absolute inset-0 bg-black/50"></div>
        
        <h1 class="relative z-10 font-serif text-6xl md:text-8xl text-white font-bold tracking-widest uppercase text-center px-4">
            {{ $category->name }}
        </h1>
    </div>

    <div class="container mx-auto px-4 py-8">
        
        {{-- 2. NAVIGASI ATAS (Football, Futsal, dll) --}}
        <div class="flex flex-wrap justify-center gap-3 mb-10">
            @foreach(['Football', 'Futsal', 'Running', 'Basketball'] as $nav)
                <a href="{{ route('category.detail', Str::slug($nav)) }}" 
                   class="px-8 py-3 rounded-full border border-gray-300 font-bold text-sm uppercase transition duration-300
                   {{ $category->name == $nav ? 'bg-black text-white border-black' : 'text-gray-700 hover:border-black' }}">
                    {{ $nav }}
                </a>
            @endforeach
        </div>

        {{-- 3. FILTER CARDS (4 Kotak Besar - PERSIS FIGMA) --}}
        {{-- Ini Livewire Filternya: Saat diklik, dia memerintah controller untuk filter produk --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-16">
            
        {{-- Loop Sub-Kategori (Anak) --}}
            @foreach($children as $child)
                @php
                    // 1. TRIK MAPPING GAMBAR
                    $bgImage = match($child->slug) {
                        'football-shoes' => 'https://images.unsplash.com/photo-1511886929837-354d827aae26?q=80&w=800&auto=format&fit=crop',
                        'football-jerseys'        => 'https://u-mercari-images.mercdn.net/photos/m56559181252_1.jpg',
                        'football-equipment'      => 'https://i.pinimg.com/1200x/25/1d/da/251ddabf651ed1ade0f58061cad0be82.jpg',
                        'football-accessories'    => 'https://i.pinimg.com/736x/58/83/06/58830681d35b38d346e97a6b4ef8722f.jpg',

                        'running-shoes'          => 'https://i.pinimg.com/1200x/5a/d8/f1/5ad8f17051f030ce4b38d049dad85011.jpg',
                        'running-jersey'        => 'https://i.pinimg.com/1200x/8a/83/2b/8a832b0593cb923d029fa5cf534a8539.jpg',
                        'running-accessories'    => 'https://i.pinimg.com/1200x/a8/ef/0b/a8ef0b4a6a2ec0d6a742952298d76f75.jpg',
                        'running-equipment'    => 'https://i.pinimg.com/1200x/6d/af/7d/6daf7dd08b0450b9aba7f6d84d62d066.jpg',

                        'basketball-shoes'       => 'https://i.pinimg.com/736x/cb/3a/f7/cb3af796eac8bbef1497edcd398ebd09.jpg',
                        'basketball-jersey'     => 'https://i.pinimg.com/736x/59/cd/4e/59cd4e9d956f881692b4b2dab2d7e944.jpg',
                        'basketball-accessories' => 'https://i.pinimg.com/1200x/20/a7/96/20a796a8185c990804fbea75f0098ba0.jpg',
                        'basketball-equipment'   => 'https://i.pinimg.com/736x/71/d2/60/71d26062b3d65cc8f8f429eafc78af36.jpg',

                        'futsal-shoes'          => 'https://i.pinimg.com/1200x/e9/e6/e9/e9e6e92a9540dec721461a5d58308168.jpg',
                        'futsal-jersey'        => 'https://i.pinimg.com/736x/6e/c7/b3/6ec7b32f529349726ad72ac6219abe05.jpg',
                        'futsal-accessories'    => 'https://i.pinimg.com/1200x/c7/32/eb/c732eb79eb830e65a4af67327068c42c.jpg', 
                        'futsal-equipment'    => 'https://i.pinimg.com/736x/3f/c4/d4/3fc4d4ccc61b00d783df3a628a5ed529.jpg',
                        
                        default          => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?q=80&w=800&auto=format&fit=crop'
                    };

                    // 2. TRIK MAPPING TEKS (SLOGAN) - INI YANG BARU KITA TAMBAH
                    $subtitle = match($child->slug) {
                        'football-shoes'          => 'Dominate the Field',  // Teks untuk Sepatu
                        'football-jerseys'        => 'Wear Your Pride',     // Teks untuk Jersey
                        'football-equipment'      => 'Pro Level Gear',      // Teks untuk Alat
                        'football-accessories'    => 'Essential Add-ons',   // Teks untuk Aksesoris
                        default          => 'Premium Sport Gear'   // Teks default jika slug tidak cocok
                    };
                @endphp

                <div wire:click="selectCategory({{ $child->id }})" 
                     class="group relative h-[300px] rounded-[30px] overflow-hidden cursor-pointer shadow-lg transition-all duration-300 hover:-translate-y-2
                     {{ $activeChildId == $child->id ? 'ring-4 ring-yellow-400' : '' }}">
                    
                    {{-- Gambar Background --}}
                    <img src="{{ $bgImage }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    
                    {{-- Overlay Gradasi Hitam --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>

                    {{-- Teks di Bawah --}}
                    <div class="absolute bottom-0 left-0 p-6 w-full">
                        <h3 class="text-white font-bold text-2xl uppercase mb-1">{{ $child->name }}</h3>
                        <div class="flex justify-between items-center">
                            
                            {{-- DISINI KITA PANGGIL VARIABEL $subtitle TADI --}}
                            <p class="text-gray-300 text-xs">{{ $subtitle }}</p>
                            
                            {{-- Tombol View More Bulat --}}
                            <div class="bg-white text-black px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wide group-hover:bg-yellow-400 transition">
                                View More
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- 4. JUDUL HASIL FILTER --}}
        <div class="mb-6 border-b pb-4 flex justify-between items-end">
            <h2 class="font-serif text-4xl font-bold uppercase">
                {{ $activeChildId ? $children->find($activeChildId)->name : 'All Collection' }}
            </h2>
            <p class="text-gray-500">{{ $products->total() }} items </p>
        </div>

        {{-- 5. LIST PRODUK (Grid) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition group border border-gray-100">
                    <div class="relative w-full aspect-square bg-gray-100">
                        <img src="{{ asset('storage/' . $product->thumbnail) }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-cover">
                        
                        {{-- Badge Kategori --}}
                        <div class="absolute top-3 left-3 bg-black text-white text-[10px] font-bold px-2 py-1 rounded uppercase">
                            {{ $product->categories->first()->name ?? 'Sport' }}
                        </div>
                    </div>
                    
                    <div class="p-4 text-center">
                        <h3 class="font-bold text-lg text-gray-900 truncate">{{ $product->name }}</h3>
                        <p class="text-gray-500 text-sm mb-2">Galaxy Sport Store</p>
                        <p class="font-bold text-lg mb-4">Rp {{ number_format($product->base_price, 0, ',', '.') }}</p>
                        
                        <a href="{{ route('product.detail', $product->slug) }}" 
                           class="inline-block border border-black text-black px-6 py-2 rounded-full text-sm font-bold hover:bg-black hover:text-white transition uppercase">
                            Buy Now
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center">
                    <img src="https://i.pinimg.com/1200x/59/27/3f/59273fd2918b801b34d69fd03d42a03f.jpg" class="h-40 mx-auto mb-4 opacity-100">
                    <h3 class="text-xl font-bold text-gray-400">Produk tidak ditemukan</h3>
                    <p class="text-gray-400">Coba pilih kategori lain atau reset filter.</p>
                    <button wire:click="selectCategory(null)" class="mt-4 text-yellow-600 font-bold underline">Reset Filter</button>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-12">
            {{ $products->links() }}
        </div>
    </div>
</div>