<div class="min-h-screen bg-white">
    
    {{-- LOGIC GAMBAR HEADER (TETAP SAMA) --}}
    @php
        $headerImage = match($category->slug) {
            'football'   => 'https://i.pinimg.com/736x/21/52/ed/2152ed755653820547ed2303f8b1c19a.jpg',
            'futsal'     => 'https://i.pinimg.com/1200x/63/b1/17/63b117c30358a5ebe1fd98905ae5f9a8.jpg',
            'running'    => 'https://i.pinimg.com/736x/a9/8e/66/a98e66df3f9d931b7704478a5ffd6354.jpg',
            'basketball' => 'https://images.unsplash.com/photo-1519861531473-9200262188bf?q=80&w=2000&auto=format&fit=crop',
            default      => 'https://images.unsplash.com/photo-1536121752905-02ab90945c26?q=80&w=2000&auto=format&fit=crop'
        };
    @endphp

    {{-- CSS Khusus (TETAP SAMA) --}}
    <style>
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    {{-- 1. HERO HEADER (TETAP SAMA) --}}
    <div class="relative w-auto h-[250px] md:h-[400px] flex items-center justify-center bg-cover bg-center"
         style="background-image: url('{{ $headerImage }}');">
        <div class="absolute inset-0 bg-black/50"></div>
        <h1 class="relative z-10 font-montserrat text-4xl md:text-8xl text-white font-extrabold tracking-widest uppercase text-center px-4">
            {{ $category->name }}
        </h1>
    </div>

    <div class="container mx-auto px-4 py-8">
        
        {{-- 2. NAVIGASI UTAMA (TETAP SAMA: 2x2 di Mobile) --}}
        <div class="grid grid-cols-2 md:flex md:flex-wrap md:justify-center gap-3 mb-10">
            @foreach(['Football', 'Futsal', 'Running', 'Basketball'] as $nav)
                <a href="{{ route('category.detail', Str::slug($nav)) }}" 
                   class="px-4 py-3 md:px-8 md:py-3 rounded-full border border-gray-300 font-bold text-xs md:text-sm uppercase transition duration-300 text-center
                   {{ $category->name == $nav ? 'bg-black text-white border-green-500' : 'text-gray-700 hover:border-black hover:bg-gray-50' }}">
                    {{ $nav }}
                </a>
            @endforeach
        </div>

        {{-- 3. FILTER CARDS (SUB-KATEGORI) --}}
        <div class="flex items-center justify-between mb-2 md:mb-6">
            <h2 class="text-2xl md:text-4xl font-extrabold text-gray-900" style="font-family: 'Montserrat', sans-serif !important;">
                Shop by Category
            </h2>
            <span class="text-xs text-gray-400 md:hidden animate-pulse">Swipe →</span>
        </div>

        <div class="hide-scroll flex md:grid md:grid-cols-4 gap-4 mb-10 overflow-x-auto snap-x py-4 px-1">
            
            @foreach($children as $child)
                @php
                    // MAPPING GAMBAR (TETAP SAMA)
                    $bgImage = match($child->slug) {
                        'football-shoes' => 'https://images.unsplash.com/photo-1511886929837-354d827aae26?q=80&w=800&auto=format&fit=crop',
                        'football-jerseys' => 'https://u-mercari-images.mercdn.net/photos/m56559181252_1.jpg',
                        'football-equipment' => 'https://i.pinimg.com/1200x/25/1d/da/251ddabf651ed1ade0f58061cad0be82.jpg',
                        'football-accessories' => 'https://i.pinimg.com/736x/58/83/06/58830681d35b38d346e97a6b4ef8722f.jpg',
                        'running-shoes' => 'https://i.pinimg.com/1200x/5a/d8/f1/5ad8f17051f030ce4b38d049dad85011.jpg',
                        'running-jersey' => 'https://i.pinimg.com/1200x/8a/83/2b/8a832b0593cb923d029fa5cf534a8539.jpg',
                        'running-accessories' => 'https://i.pinimg.com/1200x/a8/ef/0b/a8ef0b4a6a2ec0d6a742952298d76f75.jpg',
                        'running-equipment' => 'https://i.pinimg.com/1200x/6d/af/7d/6daf7dd08b0450b9aba7f6d84d62d066.jpg',
                        'basketball-shoes' => 'https://i.pinimg.com/736x/cb/3a/f7/cb3af796eac8bbef1497edcd398ebd09.jpg',
                        'basketball-jersey' => 'https://i.pinimg.com/736x/59/cd/4e/59cd4e9d956f881692b4b2dab2d7e944.jpg',
                        'basketball-accessories' => 'https://i.pinimg.com/1200x/20/a7/96/20a796a8185c990804fbea75f0098ba0.jpg',
                        'basketball-equipment' => 'https://i.pinimg.com/736x/71/d2/60/71d26062b3d65cc8f8f429eafc78af36.jpg',
                        'futsal-shoes' => 'https://i.pinimg.com/1200x/e9/e6/e9/e9e6e92a9540dec721461a5d58308168.jpg',
                        'futsal-jersey' => 'https://i.pinimg.com/736x/6e/c7/b3/6ec7b32f529349726ad72ac6219abe05.jpg',
                        'futsal-accessories' => 'https://i.pinimg.com/1200x/c7/32/eb/c732eb79eb830e65a4af67327068c42c.jpg', 
                        'futsal-equipment' => 'https://i.pinimg.com/736x/3f/c4/d4/3fc4d4ccc61b00d783df3a628a5ed529.jpg',
                        default => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?q=80&w=800&auto=format&fit=crop'
                    };
                    $subtitle = match($child->slug) {
                        'football-shoes' => 'Dominate the Field',
                        'football-jerseys' => 'Wear Your Pride',
                        'football-equipment' => 'Pro Level Gear',
                        'football-accessories' => 'Essential Add-ons',
                        default => 'Premium Gear'
                    };
                @endphp

                {{-- 👇 UPDATE DISINI: Saya pakai 'onclick' biasa, bukan @click Alpine. --}}
                {{-- Ini DIJAMIN aman tidak mengganggu wire:click --}}
                <div wire:click="selectCategory({{ $child->id }})" 
                     onclick="document.getElementById('products-section').scrollIntoView({ behavior: 'smooth' })"
                     class="group relative h-[300px] w-[80%] md:w-auto flex-shrink-0 snap-center rounded-[30px] overflow-hidden cursor-pointer shadow-md transition-all duration-300 hover:-translate-y-2
                     {{ $activeChildId == $child->id ? 'ring-4 ring-yellow-400 ring-offset-2' : '' }}">
                    
                    <img src="{{ $bgImage }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>

                    <div class="absolute bottom-0 left-0 p-6 w-full">
                        <h3 class="text-white font-bold text-2xl uppercase mb-1 leading-none">{{ $child->name }}</h3>
                        <div class="flex justify-between items-end mt-2">
                            <p class="text-gray-300 text-xs">{{ $subtitle }}</p>
                            <div class="bg-white text-black px-5 py-2 rounded-full text-[10px] font-bold uppercase tracking-wide group-hover:bg-yellow-400 transition">
                                View More
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- 4. JUDUL HASIL FILTER & DROPDOWN SORTIR MEWAH --}}
        <div id="products-section" class="mb-6 border-b pb-4 flex flex-col md:flex-row md:justify-between md:items-end gap-4 scroll-mt-24">
            <div>
                <h2 class="font-montserrat text-2xl md:text-4xl font-extrabold uppercase text-gray-900">
                    {{ $activeChildId ? $children->find($activeChildId)->name : 'All Collection' }}
                </h2>
                @if($activeChildId)
                    <button wire:click="selectCategory(null)" class="text-xs text-red-500 font-bold underline mt-1 md:hidden">Clear Filter</button>
                @endif
            </div>
            
            {{-- Kotak Info Item & Sortir Mewah (AlpineJS + Livewire) --}}
            <div class="flex items-center gap-4 w-full md:w-auto z-40">
                <p class="text-gray-500 text-sm md:text-base hidden md:block whitespace-nowrap">{{ $products->total() }} items </p>
                
                {{-- Custom Alpine Dropdown --}}
                <div x-data="{ open: false }" class="relative w-full md:w-60">
                    {{-- Tombol Trigger --}}
                    <button @click="open = !open" @click.away="open = false" type="button" 
                            class="w-full flex justify-between items-center bg-white border-2 border-gray-100  rounded-full px-6 py-2.5 text-sm font-bold text-gray-800 transition-colors duration-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black">
                        
                        <span class="flex items-center gap-2">
                            {{-- Ikon Filter/Sort --}}
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-gray-400"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h14.25M3 9h9.75M3 13.5h9.75m4.5-4.5v12m0 0l-3.75-3.75M17.25 21L21 17.25" /></svg>
                            
                            {{-- Teks Dinamis mengikuti pilihan --}}
                            <span>
                                @if($sortBy === 'latest') Latest Arrivals
                                @elseif($sortBy === 'price_asc') Price: Low to High
                                @elseif($sortBy === 'price_desc') Price: High to Low
                                @endif
                            </span>
                        </span>
                        
                        {{-- Ikon Panah (Muter saat diklik) --}}
                        <svg :class="open ? 'rotate-180' : ''" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 transition-transform duration-300"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                    </button>

                    {{-- Pop-up Menu Melayang --}}
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-2"
                         class="absolute right-0 mt-3 w-full bg-white border border-gray-100 rounded-2xl shadow-2xl z-50 overflow-hidden"
                         style="display: none;">
                        
                        <div class="py-2">
                            {{-- Opsi 1 --}}
                            <button wire:click="$set('sortBy', 'latest')" @click="open = false" 
                                    class="w-full text-left px-6 py-3 text-sm font-bold transition-colors flex items-center justify-between {{ $sortBy === 'latest' ? 'text-black bg-gray-50' : 'text-gray-400 hover:text-black hover:bg-gray-50' }}">
                                Latest Arrivals
                                @if($sortBy === 'latest') <span class="text-green-500">✔</span> @endif
                            </button>
                            
                            {{-- Opsi 2 --}}
                            <button wire:click="$set('sortBy', 'price_asc')" @click="open = false" 
                                    class="w-full text-left px-6 py-3 text-sm font-bold transition-colors flex items-center justify-between {{ $sortBy === 'price_asc' ? 'text-black bg-gray-50' : 'text-gray-400 hover:text-black hover:bg-gray-50' }}">
                                Price: Low to High
                                @if($sortBy === 'price_asc') <span class="text-green-500">✔</span> @endif
                            </button>
                            
                            {{-- Opsi 3 --}}
                            <button wire:click="$set('sortBy', 'price_desc')" @click="open = false" 
                                    class="w-full text-left px-6 py-3 text-sm font-bold transition-colors flex items-center justify-between {{ $sortBy === 'price_desc' ? 'text-black bg-gray-50' : 'text-gray-400 hover:text-black hover:bg-gray-50' }}">
                                Price: High to Low
                                @if($sortBy === 'price_desc') <span class="text-green-500">✔</span> @endif
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

       {{-- 5. LIST PRODUK (TETAP SAMA SEPERTI YANG KAMU SUKA) --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            @forelse($products as $product)
                
                {{-- 👇 LOGIKA SAKTI: Tentukan slug kategori apa yang harus dikirim --}}
                @php
                    // Jika user sedang klik filter sub-kategori (misal: basketball-equipment), kirim slug itu.
                    // Jika tidak, kirim slug kategori utama (misal: basketball).
                    $contextSlug = $activeChildId ? $children->find($activeChildId)->slug : $category->slug;
                @endphp

                {{-- 👇 UBAH TAG <a> INI (Masukkan ke dalam array) --}}
                <a href="{{ route('product.detail', ['slug' => $product->slug, 'category' => $contextSlug]) }}" class="bg-white border border-gray-100 rounded-xl p-3 hover:shadow-lg transition group">
                    <div class=" bg-white aspect-square mb-3 rounded-xl overflow-hidden">
                        <img src="{{ asset('storage/' . $product->thumbnail) }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition">
                    </div>
                    
                    <div class="text-center flex-1 flex flex-col items-center">
                        <h3 class="font-bold text-sm md:text-base text-gray-900 truncate w-full mb-1">{{ $product->name }}</h3>
                        <p class="text-gray-400 text-xs mb-2">Galaxy Sport Store</p>
                        <p class="font-bold text-base md:text-lg mb-4 text-black">Rp {{ number_format($product->base_price, 0, ',', '.') }}</p>
                        <button class="w-full md:w-auto px-6 py-2 rounded-full border border-black bg-white text-black text-xs md:text-sm font-bold uppercase tracking-wider hover:bg-black hover:text-white transition duration-300">
                            Buy Now
                        </button>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-20 text-center">
                    <img src="" class="h-32 md:h-40 mx-auto mb-4 opacity-100">
                    <h3 class="text-lg md:text-xl font-bold text-gray-400">Produk tidak ditemukan</h3>
                    <button wire:click="selectCategory(null)" class="mt-4 text-black border-b-2 border-black font-bold">Reset Filter</button>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-12">
            {{ $products->links() }}
        </div>
    </div>
</div>