@extends('layouts.front')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="container mx-auto px-4 min-h-screen">
    
    {{-- Header --}}
    {{-- <div class="flex flex-col md:flex-row justify-between items-center mb-8 mt-[80px]">
        <div>
            <nav class="text-xs mb-2 text-gray-500">
                <a href="/" class="hover:text-galaxy-gold">Home</a> / 
                <span class="text-galaxy-black font-bold">My Orders</span>
            </nav>
            <h1 class="font-serif text-3xl font-bold text-galaxy-black">My Orders</h1>
        </div>
    </div> --}}

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if($orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-galaxy-black text-white text-xs uppercase tracking-widest">
                            <th class="px-6 py-5 font-semibold">Order ID</th>
                            <th class="px-6 py-5 font-semibold">Tanggal</th>
                            <th class="px-6 py-5 font-semibold">Total Amount</th>
                            <th class="px-6 py-5 font-semibold">Status</th>
                            <th class="px-6 py-5 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($orders as $order)
                        <tr class="hover:bg-gray-50 transition duration-150 group">
                            <td class="px-6 py-5 font-bold text-galaxy-black font-mono">
                                #{{ $order->id }}
                            </td>
                            <td class="px-6 py-5 text-gray-500">
                                {{ $order->created_at->format('d M Y') }}
                                <span class="text-xs text-gray-400 block">{{ $order->created_at->format('H:i') }} WIB</span>
                            </td>
                            <td class="px-6 py-5 font-bold text-galaxy-black">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-5">
                                @php
                                    $statusClass = match($order->status) {
                                        'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                        'paid' => 'bg-green-100 text-green-800 border-green-200',
                                        'shipped', 'on_delivery' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        'completed' => 'bg-gray-100 text-gray-800 border-gray-200',
                                        'cancelled' => 'bg-red-100 text-red-800 border-red-200',
                                        default => 'bg-gray-100 text-gray-800',
                                    };
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusClass }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <a href="{{ route('front.orders.show', $order->id) }}" 
                                   class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded-full text-xs font-bold uppercase tracking-wide text-gray-700 hover:bg-galaxy-black hover:text-white hover:border-galaxy-black transition duration-300">
                                    View Details
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            {{-- Empty State --}}
            <div class="text-center py-20">
                <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                </div>
                <h2 class="font-serif text-xl font-bold text-gray-800 mb-2">No orders found</h2>
                <p class="text-gray-500 mb-6">You haven't placed any orders yet.</p>
                <a href="{{ route('home') }}" class="inline-block bg-galaxy-black text-white px-8 py-3 rounded-full font-bold text-sm uppercase tracking-wide hover:bg-galaxy-gold hover:text-black transition duration-300">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
</div>
@endsection