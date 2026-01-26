@extends('layouts.front')
@section('title', 'Keranjang Belanja')

@section('content')
<h1 class="text-2xl font-bold mb-6">Keranjang Belanja Kamu</h1>

@if($cartItems->isEmpty())
    <p>Keranjang masih kosong. <a href="{{ route('home') }}" class="text-blue-600 underline">Ayo belanja!</a></p>
@else
    <table class="w-full bg-white shadow rounded overflow-hidden">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-4 text-left">Produk</th>
                <th class="p-4">Harga</th>
                <th class="p-4">Jumlah</th>
                <th class="p-4">Subtotal</th>
                <th class="p-4">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cartItems as $item)
            <tr class="border-t">
                <td class="p-4">
                    <p class="font-bold">{{ $item->productVariant->product->name }}</p>
                    <p class="text-sm text-gray-500">Size: {{ $item->productVariant->size }}</p>
                </td>
                <td class="p-4 text-center">Rp {{ number_format($item->price) }}</td>
                <td class="p-4 text-center">
                    <form action="{{ route('cart.update', $item->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="number" name="quantity" value="{{ $item->quantity }}" 
                               min="1" class="border w-16 p-1 text-center" onchange="this.form.submit()">
                    </form>
                </td>
                <td class="p-4 text-center">Rp {{ number_format($item->price * $item->quantity) }}</td>
                <td class="p-4 text-center">
                    <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-8 flex justify-between items-center bg-white p-6 shadow rounded">
        <h2 class="text-xl font-bold">Total Pembayaran: Rp {{ number_format($total) }}</h2>
    @auth
        <a href="{{ route('checkout.index') }}" class="bg-blue-600 text-white px-8 py-3 rounded font-bold">
            LANJUT CHECKOUT
        </a>
    @else
        <a href="{{ route('login') }}" class="bg-gray-800 text-white px-8 py-3 rounded font-bold">
            LOGIN UNTUK CHECKOUT
        </a>
@endauth
    </div>
@endif
@endsection