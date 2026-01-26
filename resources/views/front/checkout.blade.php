@extends('layouts.front')
@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Checkout</h1>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="md:col-span-2">
                <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                    <h2 class="text-xl font-semibold mb-4">Pilih Alamat Pengiriman</h2>
                    
                    @if($addresses->isEmpty())
                        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4" role="alert">
                            <p>Kamu belum punya alamat. <a href="{{ route('address.create') }}" class="font-bold underline">Tambah Alamat Baru</a></p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($addresses as $address)
                                <label class="block border rounded-lg p-4 cursor-pointer hover:bg-gray-50 transition">
                                    <div class="flex items-start">
                                        <input type="radio" name="address_id" value="{{ $address->id }}" class="mt-1 mr-3" {{ $address->is_default ? 'checked' : '' }} required>
                                        <div>
                                            <span class="font-bold">{{ $address->receiver_name }}</span> 
                                            <span class="text-gray-500 text-sm">({{ $address->phone }})</span>
                                            <p class="text-gray-600 mt-1">{{ $address->address_detail }}, {{ $address->city }}, {{ $address->postal_code }}</p>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="md:col-span-1">
                <div class="bg-white p-6 rounded-lg shadow-md sticky top-4">
                    <h2 class="text-xl font-semibold mb-4">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-4 mb-6">
                        @foreach($cart->items as $item)
                            <div class="flex justify-between items-center text-sm">
                                <div>
                                    <p class="font-medium">{{ $item->productVariant->product->name }}</p>
                                    <p class="text-gray-500">Size: {{ $item->productVariant->size }} x {{ $item->quantity }}</p>
                                </div>
                                <p>Rp {{ number_format($item->price * $item->quantity) }}</p>
                            </div>
                        @endforeach
                    </div>

                    <hr class="my-4">

                    <div class="flex justify-between font-bold text-lg mb-6">
                        <span>Total Bayar</span>
                        <span class="text-blue-600">Rp {{ number_format($cart->items->sum(fn($i) => $i->price * $i->quantity)) }}</span>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition shadow-lg">
                        KONFIRMASI PESANAN
                    </button>
                    
                    <p class="text-xs text-gray-500 mt-4 text-center">
                        Dengan menekan tombol, kamu setuju dengan syarat & ketentuan Galaxy Sport Store.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection