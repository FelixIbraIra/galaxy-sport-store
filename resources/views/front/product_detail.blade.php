@extends('layouts.front')
@section('title', $product->name)

@section('content')
<div class="flex bg-white p-6 shadow rounded">
    <div class="w-1/2 h-80 bg-gray-200 flex items-center justify-center">Gambar</div>
    <div class="w-1/2 ml-10">
        <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
        <p class="text-2xl text-blue-600 my-4">Rp {{ number_format($product->base_price) }}</p>
        <p class="text-gray-600">{{ $product->description }}</p>

        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-8">
            @csrf
            <div class="mb-4">
                <label class="block mb-2 font-bold">Pilih Ukuran:</label>
                <select name="product_variant_id" class="border p-2 w-full mb-4 @error('product_variant_id') border-red-500 @enderror" required>
                    <option value="">-- Pilih Size --</option>
                    @foreach($product->variants as $variant)
                    <option value="{{ $variant->id }}">
                        Size {{ $variant->size }} (Stok: {{ $variant->stock }})
                    </option>
                    @endforeach
                </select>
                
                {{-- Tampilkan error teks kecil di bawah input --}}
                @error('product_variant_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-">
                <label class="block mb-2 font-bold">Jumlah:</label>
                <input type="number" name="quantity" value="1" min="1" class="border p-2 w-full mb-6">
            </div>
            
            <button type="submit" class="w-full bg-green-600 text-white py-3 rounded font-bold">
                TAMBAH KE KERANJANG
            </button>
        </form>
    </div>
</div>
@endsection