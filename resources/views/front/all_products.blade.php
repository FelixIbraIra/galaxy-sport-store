@extends('layouts.front')

@section('content')
<section class="container mx-auto px-4 py-12">
    {{-- Header Hasil Cari --}}
    <div class="mb-10 text-center">
        <p class="text-galaxy-gold font-bold uppercase tracking-widest text-sm mb-2">Search Results</p>
        <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900" style="font-family: 'Montserrat', sans-serif !important;">
            Showing for: "{{ $search }}"
        </h1>
        <p class="text-gray-500 mt-2">{{ $products->total() }} products found</p>
    </div>

    @if($products->count() > 0)
        {{-- Grid Produk --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
            @foreach($products as $product)
            <div class="bg-white border border-gray-100 rounded-2xl p-4 flex flex-col hover:shadow-xl transition duration-300 group">
                <a href="{{ route('product.detail', $product->slug) }}">
                    <div class="relative w-full aspect-square bg-gray-50 rounded-xl overflow-hidden mb-4">
                         <img src="{{ asset('storage/' . $product->thumbnail) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div>
                        <p class="text-gray-400 text-[10px] md:text-xs font-bold uppercase mb-1">
                            {{ $product->categories->first()->name ?? 'Sport' }}
                        </p>
                        <h4 class="font-bold text-gray-900 text-sm md:text-lg truncate mb-1">{{ $product->name }}</h4>
                        <p class="font-bold text-galaxy-gold text-lg">Rp {{ number_format($product->base_price, 0, ',', '.') }}</p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-12 flex justify-center">
            {{ $products->appends(['search' => $search])->links() }}
        </div>
    @else
        {{-- Jika Kosong --}}
        <div class="text-center py-20">
            <div class="inline-block p-6 bg-gray-100 rounded-full mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-gray-400">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75l-2.489-2.489m0 0a3.375 3.375 0 10-4.773-4.773 3.375 3.375 0 004.774 4.774zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Oops! Produk tidak ditemukan.</h3>
            <p class="text-gray-500">Coba gunakan kata kunci lain atau cek ejaanmu.</p>
            <a href="{{ route('home') }}" class="inline-block mt-6 bg-black text-white px-8 py-3 rounded-full font-bold hover:bg-galaxy-gold hover:text-black transition">Kembali Belanja</a>
        </div>
    @endif
</section>
@endsection