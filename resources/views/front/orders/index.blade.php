@extends('layouts.front')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="container mx-auto px-4 min-h-screen py-8">
    
    {{-- Breadcrumb --}}
    {{-- <div class="flex flex-col md:flex-row justify-between items-center mb-6 md:mb-8">
        <div class="w-full">
            <nav class="text-xs mb-2 text-gray-500">
                <a href="/" class="hover:text-galaxy-gold transition">Home</a> / 
                <span class="text-galaxy-black font-bold">My Orders</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-3xl font-bold text-galaxy-black">My Orders</h1>
        </div>
    </div> --}}

    @if($orders->count() > 0)
        
        {{-- =========================================================
             1. TAMPILAN DESKTOP (TABEL) - Hidden di Mobile
           ========================================================= --}}
        <div class="hidden md:block bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-galaxy-black text-white text-xs uppercase tracking-widest">
                            <th class="px-6 py-5 font-semibold">Order ID</th>
                            <th class="px-6 py-5 font-semibold">Tanggal</th>
                            <th class="px-6 py-5 font-semibold">Produk</th> {{-- Kolom Baru di Desktop --}}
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
                            {{-- Preview Produk di Desktop (Hanya nama 1 produk pertama + sisa) --}}
                            <td class="px-6 py-5 text-gray-600">
                                @php $firstItem = $order->items->first(); @endphp
                                @if($firstItem)
                                    <div class="font-bold text-black">{{ $firstItem->productVariant->product->name ?? 'Product Deleted' }}</div>
                                    <div class="text-xs text-gray-400">
                                        Size: {{ $firstItem->productVariant->size ?? '-' }} | Qty: {{ $firstItem->quantity }}
                                    </div>
                                    @if($order->items->count() > 1)
                                        <div class="text-xs text-galaxy-gold font-bold mt-1">+ {{ $order->items->count() - 1 }} produk lainnya</div>
                                    @endif
                                @endif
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
                                {{-- Keterangan Retur (Desktop) --}}
                                @if($order->orderReturn)
                                    @php
                                        $retColor = match($order->orderReturn->status) {
                                            'pending' => 'text-yellow-600 bg-yellow-50 border-yellow-200',
                                            'approved' => 'text-green-600 bg-green-50 border-green-200',
                                            'rejected' => 'text-red-600 bg-red-50 border-red-200',
                                            default => 'text-gray-600 bg-gray-50 border-gray-200',
                                        };
                                        $retIcon = match($order->orderReturn->status) {
                                            'pending' => '⏳', 'approved' => '✅', 'rejected' => '❌', default => '🔄',
                                        };
                                    @endphp
                                    <div class="mt-2 block">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $retColor }}">
                                            {{ $retIcon }} Retur {{ ucfirst($order->orderReturn->status) }}
                                        </span>
                                    </div>
                                @endif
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
        </div>

        {{-- =========================================================
             2. TAMPILAN MOBILE (KARTU) - Hidden di Desktop
           ========================================================= --}}
        <div class="md:hidden space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm flex flex-col gap-4">
                    
                    {{-- 1. Baris Atas: ID & Status --}}
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Order ID</span>
                            <p class="font-mono text-base font-bold text-galaxy-black">#{{ $order->id }}</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        
                        {{-- Status Badge --}}
                        @php
                            $statusClassMobile = match($order->status) {
                                'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                'paid' => 'bg-green-100 text-green-800 border-green-200',
                                'shipped', 'on_delivery' => 'bg-blue-100 text-blue-800 border-blue-200',
                                'completed' => 'bg-gray-100 text-gray-800 border-gray-200',
                                'cancelled' => 'bg-red-100 text-red-800 border-red-200',
                                default => 'bg-gray-100 text-gray-800',
                            };
                        @endphp
                        <span class="px-2 py-1 rounded text-[10px] font-bold border uppercase tracking-wide {{ $statusClassMobile }}">
                            {{ $order->status }}
                        </span>
                        {{-- Keterangan Retur (Mobile) --}}
                        @if($order->orderReturn)
                            @php
                                $retColorMob = match($order->orderReturn->status) {
                                    'pending' => 'text-yellow-600 bg-yellow-50 border-yellow-200',
                                    'approved' => 'text-green-600 bg-green-50 border-green-200',
                                    'rejected' => 'text-red-600 bg-red-50 border-red-200',
                                    default => 'text-gray-600 bg-gray-50 border-gray-200',
                                };
                            @endphp
                            <div class="mt-1 flex justify-end">
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold border {{ $retColorMob }}">
                                    Retur {{ ucfirst($order->orderReturn->status) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- 2. Baris Tengah: LIST PRODUK (LOOPING) --}}
                    <div class="border-t border-gray-50 pt-3 flex flex-col gap-3">
                        @foreach($order->items as $item)
                        <div class="flex gap-3">
                            {{-- Gambar Kecil --}}
                            <div class="w-14 h-14 bg-gray-50 rounded-lg overflow-hidden shrink-0 border border-gray-100">
                                @if($item->productVariant && $item->productVariant->product)
                                    <img src="{{ asset('storage/' . $item->productVariant->product->thumbnail) }}" 
                                         alt="{{ $item->productVariant->product->name }}" 
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-300 bg-gray-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    </div>
                                @endif
                            </div>
                            
                            {{-- Info Barang --}}
                            <div class="flex-1">
                                <h4 class="font-bold text-sm text-galaxy-black line-clamp-1">
                                    {{ $item->productVariant->product->name ?? 'Produk dihapus' }}
                                </h4>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[10px] bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded font-bold">
                                        Size: {{ $item->productVariant->size ?? '-' }}
                                    </span>
                                    <span class="text-xs text-gray-500">x {{ $item->quantity }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- 3. Baris Bawah: Total & Tombol --}}
                    <div class="border-t border-dashed border-gray-100 pt-3">
                        <div class="flex justify-between items-end mb-3">
                            <span class="text-xs text-gray-500 font-bold">Total Belanja</span>
                            <span class="text-lg font-bold text-galaxy-black">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </span>
                        </div>
                        
                        <a href="{{ route('front.orders.show', $order->id) }}" 
                           class="w-full flex items-center justify-center gap-2 bg-white border border-black text-black py-3 rounded-lg font-bold text-sm uppercase tracking-wide hover:bg-black hover:text-white transition duration-300">
                            View Details
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                        </a>
                    </div>

                </div>
            @endforeach
        </div>

    @else
        {{-- Empty State (Mobile & Desktop) --}}
        <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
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
@endsection