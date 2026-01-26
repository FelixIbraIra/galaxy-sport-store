@extends('layouts.front')
@section('title', 'Katalog Produk')

@section('content')
<h1 class="text-2xl font-bold mb-6">Koleksi Produk Olahraga</h1>
<div class="grid grid-cols-4 gap-6">
    @foreach($products as $product)
    <div class="bg-white p-4 shadow rounded">
        <div class="h-40 bg-gray-200 mb-4 flex items-center justify-center text-gray-400">Gambar Produk</div>
        <h2 class="font-bold text-lg">{{ $product->name }}</h2>
        <p class="text-blue-600 font-semibold">Rp {{ number_format($product->base_price) }}</p>
        <a href="{{ route('product.detail', $product->slug) }}" 
           class="mt-4 block text-center bg-blue-600 text-white py-2 rounded">Lihat Detail</a>
    </div>
    @endforeach
</div>
<div class="mt-8">
    {{ $products->links() }} 
</div>
@endsection