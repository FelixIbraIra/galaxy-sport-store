@extends('layouts.front')
@section('title', 'Order Details #' . $order->id)

@section('content')
<div class="container mx-auto px-4  min-h-screen">
    
    {{-- Breadcrumb --}}
    <nav class="text-xs mb-6 text-gray-500 mt-2">
        <a href="{{ route('front.orders.index') }}" class="hover:text-galaxy-gold">My Orders</a> / 
        <span class="text-galaxy-black font-bold">Order #{{ $order->id }}</span>
    </nav>

    {{-- Layout Split View (3 Kolom: 2 Kiri, 1 Kanan) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- BAGIAN KIRI: DETAIL ORDER --}}
        <div class="lg:col-span-2 space-y-8">
            
            {{-- 1. Order Header --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm flex flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <p class="text-sm text-gray-500">Order ID</p>
                    <h1 class="font-serif text-2xl font-bold text-galaxy-black">#{{ $order->id }}</h1>
                </div>
                <div class="text-right ">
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
                    <h2 class="font-sans text-lg font-bold text-galaxy-black mb-4">Shipping Address</h2>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        {{ $order->address_snapshot }}
                    </p>
                </div>

                {{-- Status Pengiriman (Jika ada) --}}
                @if($order->status == 'shipped' || $order->status == 'completed' || $order->shipment)
                <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <h2 class="font-sans text-lg font-bold text-galaxy-black mb-4">Delivery Status</h2>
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
                        <span class="font-sans font-bold text-2xl text-galaxy-gold">Rp {{ number_format($order->total_amount) }}</span>
                    </div>
                </div>
                {{-- ACCORDION: Proof of Delivery (Muncul jika selesai) --}}
                @if($order->status == 'completed' && $order->shipment && $order->shipment->proof_of_delivery)
                <div x-data="{ openProof: false }" class="mt-6 border-t border-gray-100 pt-5 mb-6">
                    <button @click="openProof = !openProof" type="button" class="flex justify-between items-center w-full text-left group">
                        <span class="font-bold text-sm text-galaxy-black group-hover:text-galaxy-gold transition">Proof of Delivery</span>
                        
                        {{-- Ikon Panah (Berputar saat diklik) --}}
                        <svg :class="openProof ? 'rotate-180 text-galaxy-gold' : 'text-gray-400'" class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                    {{-- Isi Konten (Foto & Catatan) --}}
                    <div x-show="openProof" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="mt-4 space-y-4" style="display: none;">
                        
                        {{-- Foto --}}
                        <div class="rounded-xl overflow-hidden border border-gray-200 bg-gray-50">
                            <img src="{{ asset('storage/' . $order->shipment->proof_of_delivery) }}" class="w-full h-auto object-cover">
                        </div>
                        
                        {{-- Catatan Kecil --}}
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 text-xs">
                            <p class="font-bold text-galaxy-black mb-1">Courier Notes:</p>
                            <p class="text-gray-600 italic leading-relaxed">"{{ $order->shipment->delivery_notes }}"</p>
                            <p class="text-[10px] text-gray-400 mt-2 pt-2 border-t border-gray-200">
                                Delivered: {{ \Carbon\Carbon::parse($order->shipment->delivered_at)->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
                @endif
                {{-- ==========================================
                     LOGIKA FITUR PENGAJUAN RETUR (3 HARI)
                     ========================================== --}}
                @if($order->status == 'completed' && $order->shipment && $order->shipment->delivered_at)
                    @php
                        // Hitung selisih hari dari waktu barang diterima
                        $deliveredDate = \Carbon\Carbon::parse($order->shipment->delivered_at);
                        $daysPassed = now()->diffInDays($deliveredDate);
                        $isEligibleForReturn = $daysPassed <= 3;
                        $hasReturn = $order->orderReturn; // Cek apakah sudah ada data retur
                    @endphp

                    <div class="mt-6 border-t border-gray-100 pt-6" x-data="{ openReturnModal: false }">
                        
                        @if($hasReturn)
                            {{-- TAMPILAN JIKA SUDAH MENGAJUKAN RETUR --}}
                            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-center">
                                <p class="text-xs text-gray-500 mb-2 uppercase tracking-wide font-bold">Return Status</p>
                                
                                @if($hasReturn->status == 'pending')
                                    <span class="inline-block bg-yellow-100 text-yellow-700 font-bold px-3 py-1.5 rounded-full text-xs border border-yellow-200">
                                        ⏳ Menunggu Konfirmasi Admin
                                    </span>
                                @elseif($hasReturn->status == 'approved')
                                    <span class="inline-block bg-green-100 text-green-700 font-bold px-3 py-1.5 rounded-full text-xs border border-green-200">
                                        ✅ Retur Disetujui
                                    </span>
                                @elseif($hasReturn->status == 'rejected')
                                    <span class="inline-block bg-red-100 text-red-700 font-bold px-3 py-1.5 rounded-full text-xs border border-red-200">
                                        ❌ Retur Ditolak
                                    </span>
                                    @if($hasReturn->admin_notes)
                                        <div class="mt-3 bg-white p-3 rounded-lg border border-red-100">
                                            <p class="text-xs text-gray-500 mb-1">Catatan Admin:</p>
                                            <p class="text-xs text-red-600 italic">"{{ $hasReturn->admin_notes }}"</p>
                                        </div>
                                    @endif
                                @endif
                            </div>

                        @elseif($isEligibleForReturn)
                            {{-- TAMPILAN JIKA MASIH DALAM MASA GARANSI 3 HARI --}}
                            <button @click="openReturnModal = true" type="button" class="w-full bg-white border-2 border-galaxy-black text-galaxy-black font-bold py-3 rounded-xl hover:bg-galaxy-black hover:text-white transition duration-300">
                                AJUKAN RETUR
                            </button>
                            <p class="text-[10px] text-center text-gray-400 mt-2 font-medium">Batas waktu retur: <span class="text-galaxy-black">{{ 3 - $daysPassed }} hari lagi</span></p>

                            {{-- MODAL POP-UP FORM RETUR --}}
                            <div x-show="openReturnModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm px-4">
                                <div @click.away="openReturnModal = false" 
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0 translate-y-8"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     class="bg-white w-full max-w-md p-6 rounded-[30px] shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scrollbar text-left">
                                    
                                    <div class="flex justify-between items-center mb-5 border-b border-gray-100 pb-3">
                                        <h2 class="font-bold text-lg text-galaxy-black">Pengajuan Retur</h2>
                                        <button type="button" @click="openReturnModal = false" class="text-gray-400 hover:text-red-500 font-bold text-2xl leading-none">&times;</button>
                                    </div>

                                    <form action="{{ route('orders.return', $order->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        
                                        <div class="mb-5 bg-yellow-50 p-4 rounded-2xl border border-yellow-100 text-xs text-yellow-700 leading-relaxed">
                                            <strong>Syarat & Ketentuan:</strong> Jelaskan detail kerusakan atau kesalahan produk. Wajib melampirkan foto atau video bukti *unboxing*/kerusakan.
                                        </div>

                                        <div class="mb-4">
                                            <label class="block text-sm font-bold text-gray-700 mb-2">Alasan Retur (Min. 10 Karakter)</label>
                                            <textarea name="reason" rows="3" required minlength="10" placeholder="Contoh: Sepatu sebelah kiri ada cacat sobek di bagian depan..."
                                                      class="w-full border-gray-200 rounded-xl focus:ring-black focus:border-black text-sm"></textarea>
                                        </div>

                                        <div class="mb-6">
                                            <label class="block text-sm font-bold text-gray-700 mb-2">Upload Bukti (Foto/Video)</label>
                                            <input type="file" name="proof_file" accept="image/jpeg,image/png,image/jpg,video/mp4" required
                                                   class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-gray-100 file:text-galaxy-black hover:file:bg-gray-200 transition cursor-pointer">
                                            <p class="text-[10px] text-red-500 mt-2">*Maksimal 20MB. Format yang didukung: JPG, PNG, MP4.</p>
                                        </div>

                                        <button type="submit" class="w-full bg-galaxy-black text-white font-bold py-4 rounded-xl hover:bg-galaxy-gold hover:text-black transition shadow-lg">
                                            SUBMIT PENGAJUAN
                                        </button>
                                    </form>
                                </div>
                            </div>

                        @else
                            {{-- TAMPILAN JIKA LEWAT 3 HARI --}}
                            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-center">
                                <p class="text-xs text-gray-500 font-medium">Masa garansi retur (3 hari) telah habis.</p>
                            </div>
                        @endif
                    </div>
                @endif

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