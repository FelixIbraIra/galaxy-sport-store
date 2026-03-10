@extends('layouts.front')

@section('content')
<section class="container mx-auto px-4 py-8 md:py-12">
    {{-- Header Hasil Cari --}}
    <div class="mb-6 md:mb-12">
        <h1 class="text-2xl md:text-4xl font-extrabold text-gray-900 font-montserrat">
            Results for: <span class="text-galaxy-gold italic">"{{ $search ?: 'All Products' }}"</span>
        </h1>
        <p class="text-gray-400 text-sm mt-1">{{ $products->total() }} items found</p>
    </div>

    {{-- =========================================================
         1. FILTER MOBILE (Horizontal Chips) - Hanya Muncul di HP
       ========================================================= --}}
    <div class="block lg:hidden mb-8">
        {{-- Kategori Chips --}}
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-2">
            {{-- Tombol Clear (Muncul kalau ada filter aktif) --}}
            @if(request('category') || request('sort'))
                <a href="{{ route('home', ['search' => request('search')]) }}" class="shrink-0 px-4 py-2 bg-red-50 text-red-600 border border-red-200 rounded-full text-xs font-bold whitespace-nowrap shadow-sm">
                    ✖ Clear
                </a>
            @endif

            {{-- Chip "All" --}}
            <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" class="shrink-0 px-4 py-2 border rounded-full text-xs font-bold whitespace-nowrap transition {{ !request('category') ? 'bg-black text-white border-black' : 'bg-white text-gray-500 border-gray-200' }}">All</a>
            
            {{-- Looping Chips Kategori --}}
            @foreach($categories as $cat)
                <a href="{{ request()->fullUrlWithQuery(['category' => $cat->slug]) }}" class="shrink-0 px-4 py-2 border rounded-full text-xs font-bold whitespace-nowrap transition {{ request('category') == $cat->slug ? 'bg-black text-white border-black' : 'bg-white text-gray-500 border-gray-200' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
        
        {{-- Sortir Dropdown Mobile --}}
        <div class="mt-4">
            <select onchange="window.location.href=this.value" class="w-full border-gray-200 rounded-lg text-sm focus:ring-galaxy-gold focus:border-galaxy-gold font-bold text-gray-700">
                <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest Arrivals</option>
                <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
            </select>
        </div>
    </div>

    {{-- =========================================================
         MAIN LAYOUT (Sidebar + Grid Produk)
       ========================================================= --}}
    <div class="flex flex-col lg:flex-row gap-8">
        
        {{-- 2. SIDEBAR FILTER DESKTOP (Hanya Muncul di Layar Besar) --}}
        <aside class="hidden lg:block w-64 shrink-0">
            <div class="sticky top-24 space-y-8">
                
                {{-- Tombol Clear Filter Desktop --}}
                @if(request('category') || request('sort'))
                <div>
                    <a href="{{ route('home', ['search' => request('search')]) }}" class="inline-flex items-center gap-2 px-4 py-3 bg-red-50 text-red-600 border border-red-200 rounded-lg text-sm font-bold w-full justify-center hover:bg-red-100 transition shadow-sm">
                        ✖ Clear All Filters
                    </a>
                </div>
                @endif
                
                {{-- List Kategori --}}
                <div>
                    <h3 class="font-bold text-gray-900 uppercase tracking-wider text-sm mb-4">Categories</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" class="text-sm flex justify-between transition {{ !request('category') ? 'text-galaxy-gold font-bold' : 'text-gray-500 hover:text-galaxy-gold' }}">
                                All Categories
                            </a>
                        </li>
                        @foreach($categories as $cat)
                        <li>
                            <a href="{{ request()->fullUrlWithQuery(['category' => $cat->slug]) }}" class="text-sm flex justify-between transition {{ request('category') == $cat->slug ? 'text-galaxy-gold font-bold' : 'text-black text-bold hover:text-galaxy-gold' }}">
                                {{ $cat->name }}
                                <span class="text-black">({{ $cat->products_count }})</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                
                {{-- Sortir List Desktop --}}
                <div class="pt-6 border-t border-gray-100">
                    <h3 class="font-bold text-gray-900 uppercase tracking-wider text-sm mb-4">Sort By</h3>
                    <select onchange="window.location.href=this.value" class="w-full border-gray-200 rounded-lg text-sm focus:ring-galaxy-gold focus:border-galaxy-gold font-bold text-gray-700 cursor-pointer">
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest Arrivals</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>
            </div>
        </aside>

        {{-- 3. GRID PRODUK --}}
        <div class="flex-1">
            @if($products->count() > 0)
                <div class="grid grid-cols-2 xl:grid-cols-3 gap-4 md:gap-6">
                    @foreach($products as $product)
                        <div class="bg-white border border-gray-100 rounded-xl p-3 md:p-4 flex flex-col hover:shadow-xl transition group">
                            <a href="{{ route('product.detail', $product->slug) }}">
                                <div class="relative aspect-square bg-gray-50 rounded-lg overflow-hidden mb-3">
                                     <img src="{{ asset('storage/' . $product->thumbnail) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                </div>
                                <div class="flex flex-wrap gap-2 mt-2">
                                    @foreach($product->categories as $category)
                                        <span class="px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full dark:bg-blue-900 dark:text-blue-300">
                                            {{ $category->name }}
                                        </span>
                                    @endforeach
                                </div>
                                <h4 class="font-bold text-gray-900 text-sm md:text-base truncate">{{ $product->name }}</h4>
                                <p class="font-bold text-galaxy-gold mt-1">Rp {{ number_format($product->base_price, 0, ',', '.') }}</p>
                            </a>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination (Appends request query sangat penting agar saat ganti halaman, filternya tidak hilang!) --}}
                <div class="mt-10">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            @else
                {{-- EMPTY STATE --}}
                <div class="text-center py-12 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
                    <div class="mb-4 text-5xl">🔍</div>
                    <h3 class="text-xl font-bold text-gray-900">No results found.</h3>
                    <p class="text-gray-500 max-w-xs mx-auto mt-2">Try clearing your filters or changing your search keywords.</p>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection