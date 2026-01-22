@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="flex bg-white p-6 shadow rounded">
    <div class="w-1/2 h-80 bg-gray-200 flex items-center justify-center">Gambar</div>
    <div class="w-1/2 ml-10">
        <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
        <p class="text-2xl text-blue-600 my-4">Rp {{ number_format($product->base_price) }}</p>
        <p class="text-gray-600">{{ $product->description }}</p>

        <form action="{{ route('cart.store') }}" method="POST" class="mt-8">
            @csrf
            <label class="block mb-2 font-bold">Pilih Ukuran:</label>
            <select name="product_variant_id" class="border p-2 w-full mb-4" required>
                <option value="">-- Pilih Size --</option>
                @foreach($product->variants as $variant)
                    <option value="{{ $variant->id }}">Size {{ $variant->size }} (Stok: {{ $variant->stock }})</option>
                @endforeach
            </select>

            <label class="block mb-2 font-bold">Jumlah:</label>
            <input type="number" name="quantity" value="1" min="1" class="border p-2 w-full mb-6">

            <button type="submit" class="w-full bg-green-600 text-white py-3 rounded font-bold">
                TAMBAH KE KERANJANG
            </button>
        </form>
    </div>
</div>
@endsection