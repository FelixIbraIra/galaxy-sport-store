@extends('layouts.front')
@section('title', 'Order Details #' . $order->id)

@section('content')
<div class="container mx-auto px-4  min-h-screen">
    
    {{-- Breadcrumb --}}
    {{-- <nav class="text-xs mb-6 text-gray-500 mt-[80px]">
        <a href="{{ route('front.orders.index') }}" class="hover:text-galaxy-gold">My Orders</a> / 
        <span class="text-galaxy-black font-bold">Order #{{ $order->id }}</span>
    </nav> --}}

    {{-- Layout Split View (3 Kolom: 2 Kiri, 1 Kanan) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- BAGIAN KIRI: DETAIL ORDER --}}
        <div class="lg:col-span-2 space-y-8">
            
            {{-- 1. Order Header --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <p class="text-sm text-gray-500">Order ID</p>
                    <h1 class="font-serif text-2xl font-bold text-galaxy-black">#{{ $order->id }}</h1>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500 mb-1">Date</p>
                    <p class="font-bold text-gray-800">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                </div>
            </div>

            {{-- 2. Items Purchased --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                <h2 class="font-serif text-lg font-bold text-galaxy-black mb-6">Items Purchased</h2>
                <div class="space-y-6">
                    @foreach($order->items as $item)
                    <div class="flex gap-4 items-start">
                        {{-- Gambar Produk --}}
                        <div class="w-20 h-20 bg-gray-100 rounded-xl overflow-hidden shrink-0 border border-gray-100">
                            <img src="{{ asset('storage/' . $item->productVariant->product->thumbnail) }}" 
                                 class="w-full h-full object-cover">
                        </div>
                        {{-- Detail --}}
                        <div class="flex-1">
                            <h3 class="font-bold text-galaxy-black">{{ $item->productVariant->product->name }}</h3>
                            <p class="text-sm text-gray-500 mb-2">Size: <span class="text-black font-semibold">{{ $item->productVariant->size }}</span></p>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->price) }}</span>
                                <span class="font-bold text-galaxy-black">Rp {{ number_format($item->price * $item->quantity) }}</span>
                            </div>
                        </div>
                    </div>
                    @if(!$loop->last) <hr class="border-gray-100"> @endif
                    @endforeach
                </div>
            </div>

            {{-- 3. Shipping Info --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Alamat --}}
                <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <h2 class="font-serif text-lg font-bold text-galaxy-black mb-4">Shipping Address</h2>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        {{ $order->address_snapshot }}
                    </p>
                </div>

                {{-- Status Pengiriman (Jika ada) --}}
                @if($order->status == 'shipped' || $order->status == 'completed' || $order->shipment)
                <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <h2 class="font-serif text-lg font-bold text-galaxy-black mb-4">Delivery Status</h2>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-gray-400">Courier</p>
                            <p class="font-bold uppercase">{{ $order->shipment->courier ?? 'JNE Regular' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Tracking Number (Resi)</p>
                            <p class="font-mono font-bold text-lg text-galaxy-gold tracking-wider">
                                {{ $order->shipment->tracking_number ?? 'Waiting for update...' }}
                            </p>
                        </div>
                    </div>
                </div>
                @endif
            </div>

        </div>

        {{-- BAGIAN KANAN: STATUS & PEMBAYARAN (Sticky) --}}
        <div class="lg:col-span-1">
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-lg sticky top-24">
                
                {{-- Status Badge Besar --}}
                <div class="text-center mb-6">
                    <p class="text-sm text-gray-500 mb-2">Current Status</p>
                    @php
                        $badgeStyle = match($order->status) {
                            'pending' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                            'paid' => 'bg-green-50 text-green-700 border-green-200',
                            'shipped', 'on_delivery' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'cancelled' => 'bg-red-50 text-red-700 border-red-200',
                            default => 'bg-gray-50 text-gray-700',
                        };
                    @endphp
                    <div class="inline-block px-6 py-2 rounded-full font-bold text-sm border uppercase tracking-wide {{ $badgeStyle }}">
                        {{ str_replace('_', ' ', $order->status) }}
                    </div>
                </div>

                {{-- Rincian Biaya --}}
                <div class="space-y-3 mb-6 border-t border-b border-gray-100 py-6">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($order->subtotal) }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Shipping Cost</span>
                        <span>Rp {{ number_format($order->shipping_cost) }}</span>
                    </div>
                    <div class="flex justify-between items-center pt-2 mt-2 border-t border-dashed border-gray-200">
                        <span class="font-bold text-galaxy-black">Total Amount</span>
                        <span class="font-serif font-bold text-2xl text-galaxy-gold">Rp {{ number_format($order->total_amount) }}</span>
                    </div>
                </div>

                {{-- LOGIKA TOMBOL BAYAR --}}
                @if($order->status == 'pending' && $snapToken)
                    
                    {{-- Load Script Midtrans --}}
                    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>

                    <button id="pay-button" class="w-full bg-galaxy-black text-white font-bold py-4 rounded-full shadow-lg shadow-black/20 hover:bg-galaxy-gold hover:text-black hover:shadow-yellow-500/30 transition duration-300 transform hover:-translate-y-1">
                        PAY NOW 🔒
                    </button>
                    <p class="text-xs text-center text-gray-400 mt-3">
                        Secure payment by Midtrans
                    </p>

                    <script type="text/javascript">
                        var payButton = document.getElementById('pay-button');
                        if(payButton) {
                            payButton.addEventListener('click', function () {
                                window.snap.pay('{{ $snapToken }}', {
                                    onSuccess: function(result){
                                        window.location.reload();
                                    },
                                    onPending: function(result){
                                        window.location.reload();
                                    },
                                    onError: function(result){
                                        alert("Pembayaran Gagal!");
                                    }
                                });
                            });
                        }
                    </script>

                @elseif($order->status == 'paid')
                    <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500 mx-auto mb-2" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                        <p class="font-bold text-green-700">Payment Successful</p>
                        <p class="text-xs text-green-600 mt-1">We are preparing your order.</p>
                    </div>
                    {{-- Tombol Print Invoice (Optional) --}}
                    {{-- <a href="#" class="block w-full text-center mt-4 text-sm font-bold text-gray-500 hover:text-black">Download Invoice</a> --}}

                @elseif($order->status == 'cancelled')
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-center">
                        <p class="font-bold text-red-700">Order Cancelled</p>
                    </div>
                @endif

            </div>
        </div>

    </div>
</div>
@endsection