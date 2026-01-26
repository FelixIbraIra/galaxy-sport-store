@extends('layouts.front')
@section('title', 'Detail Pesanan')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden">
        
        <div class="bg-gray-800 text-white p-6 flex justify-between items-center">
            <div>
                <p class="text-sm opacity-75">Order ID</p>
                <h1 class="text-2xl font-bold">#{{ $order->id }}</h1>
            </div>
            <div class="text-right">
                <span class="bg-yellow-500 text-black font-bold px-3 py-1 rounded text-sm uppercase">
                    {{ $order->status }}
                </span>
                <p class="text-sm mt-1">{{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>

        <div class="p-6">
            <div class="mb-8 border-b pb-6">
                <h2 class="text-lg font-bold mb-2">Alamat Pengiriman</h2>
                <p class="text-gray-600">{{ $order->address_snapshot }}</p>
            </div>

            <h2 class="text-lg font-bold mb-4">Rincian Pesanan</h2>
            <div class="space-y-4 mb-6">
                @foreach($order->items as $item)
                <div class="flex justify-between items-center border p-3 rounded">
                    <div class="flex items-center">
                        {{-- Kalau ada gambar produk bisa ditaruh sini --}}
                        <div>
                            <p class="font-bold">{{ $item->productVariant->product->name }}</p>
                            <p class="text-sm text-gray-500">Size: {{ $item->productVariant->size }} x {{ $item->quantity }}</p>
                        </div>
                    </div>
                    <p class="font-medium">Rp {{ number_format($item->price) }}</p>
                </div>
                @endforeach
            </div>

            <div class="flex justify-between items-center border-t pt-4 mb-8">
                <span class="text-xl font-bold">Total Tagihan</span>
                <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($order->total_amount) }}</span>
            </div>

            @if($order->status == 'pending')
                <button class="w-full bg-blue-600 text-white font-bold py-4 rounded-lg hover:bg-blue-700 transition shadow-lg text-lg">
                    BAYAR SEKARANG (QRIS)
                </button>
                <p class="text-center text-sm text-gray-500 mt-2">
                    Klik tombol di atas untuk menyelesaikan pembayaran via Midtrans.
                </p>
            @else
                <div class="bg-green-100 text-green-800 p-4 rounded text-center font-bold">
                    Pembayaran Berhasil / Order Selesai
                </div>
            @endif
        </div>
    </div>
</div>
@endsection