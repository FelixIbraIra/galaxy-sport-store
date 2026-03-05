@extends('layouts.front')
@section('title', 'Courier Portal')

@section('content')
<div class="min-h-screen bg-gray-50 pb-20">
    
    {{-- Header Khusus Kurir --}}
    <div class="bg-galaxy-black text-white px-6 py-8  shadow-lg mb-8">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-galaxy-gold text-sm font-bold uppercase tracking-widest mb-1">Galaxy Logistics</p>
                <h1 class="text-2xl font-montserrat font-extrabold">Halo, {{ Auth::user()->name }}!</h1>
            </div>
            <div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-galaxy-gold"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" /></svg>
            </div>
        </div>
        <p class="mt-4 text-sm text-gray-300">Tugas aktif hari ini: <span class="font-bold text-white">{{ $shipments->count() }} Paket</span></p>
    </div>
    {{-- Kotak Pencarian Khusus Kurir --}}
    <div class="px-4 max-w-lg mx-auto mb-6 -mt-12 relative z-10">
        <form action="{{ route('courier.dashboard') }}" method="GET" class="relative">
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Cari Resi atau Nama Penerima..." 
                   class="w-full pl-12 pr-4 py-4 bg-white border border-gray-100 rounded-2xl shadow-md focus:ring-galaxy-gold focus:border-galaxy-gold transition text-sm text-galaxy-black font-bold placeholder-gray-400">
            <div class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </div>
            @if(request('search'))
                <a href="{{ route('courier.dashboard') }}" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-red-400 hover:text-red-600 font-bold text-xs bg-red-50 px-2 py-1 rounded-md">
                    CLEAR
                </a>
            @endif
        </form>
    </div>

<div class="px-4 max-w-lg mx-auto space-y-4">
        {{-- Pesan Sukses --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-2xl font-bold text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan Error (Penjinak Silent Error) --}}
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-2xl font-bold text-sm shadow-sm">
                <p class="mb-1">Gagal mengirim konfirmasi:</p>
                <ul class="list-disc pl-5 font-normal text-xs space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @forelse($shipments as $shipment)
            {{-- Modal State menggunakan AlpineJS per Card --}}
            <div x-data="{ open: false }" class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100 relative overflow-hidden">
                
                {{-- Pita Status --}}
                <div class="absolute top-0 right-0 bg-yellow-400 text-black text-[10px] font-bold px-4 py-1 rounded-bl-xl uppercase tracking-wider">
                    On Delivery
                </div>

                <p class="text-xs text-gray-400 font-bold mb-1 mt-2">RESI: {{ $shipment->tracking_number }}</p>
                <h3 class="font-bold text-lg text-galaxy-black leading-tight">{{ $shipment->order->user->name }}</h3>
                
                {{-- Alamat Snapshot --}}
                <div class="mt-3 flex items-start gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-gray-400 shrink-0 mt-0.5"><path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" /></svg>
                    <p class="text-sm text-gray-600">{{ $shipment->order->address_snapshot }}</p>
                </div>

                {{-- Tombol Trigger Modal --}}
                <button @click="open = true" class="mt-5 w-full bg-galaxy-black text-white font-bold py-3 rounded-xl text-sm hover:bg-galaxy-gold hover:text-black transition">
                    Selesaikan Tugas
                </button>

                {{-- MODAL POPUP KONFIRMASI --}}
                <div x-show="open" style="display: none;" class="fixed inset-0 z-50 flex items-end md:items-center justify-center bg-black/60 backdrop-blur-sm">
                    <div @click.away="open = false" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="translate-y-full opacity-0"
                         x-transition:enter-end="translate-y-0 opacity-100"
                         class="bg-white w-full max-w-md p-6 rounded-t-[30px] md:rounded-[30px] shadow-2xl max-h-[90vh] overflow-y-auto custom-scrollbar">
                        
                        <div class="flex justify-between items-center mb-4 border-b border-gray-100 pb-3">
                            <h2 class="font-bold text-lg text-galaxy-black">Konfirmasi Kiriman</h2>
                            <button @click="open = false" class="text-gray-400 hover:text-red-500 font-bold text-2xl">&times;</button>
                        </div>

                        {{-- DAFTAR PRODUK (Opsi B) --}}
                        <div class="mb-5 bg-gray-50 rounded-2xl p-4 border border-gray-100">
                            <p class="text-xs font-bold text-gray-400 mb-3 uppercase tracking-wider">Isi Paket (Wajib Dicek)</p>
                            <div class="space-y-3">
                                @foreach($shipment->order->items as $item)
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-lg overflow-hidden bg-white border border-gray-200 shrink-0">
                                            <img src="{{ asset('storage/' . $item->productVariant->product->thumbnail) }}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-bold text-sm text-galaxy-black leading-tight line-clamp-1">{{ $item->productVariant->product->name }}</p>
                                            <p class="text-xs text-gray-500 mt-0.5">Size: <span class="font-bold text-black">{{ $item->productVariant->size }}</span> &nbsp;|&nbsp; Qty: <span class="font-bold text-black">{{ $item->quantity }}</span></p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <form action="{{ route('courier.complete', $shipment->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            {{-- Input Foto --}}
                            <div class="mb-4">
                                <label class="block text-sm font-bold text-gray-700 mb-2">Foto Bukti (Wajib)</label>
                                <input type="file" name="proof_of_delivery" accept="image/*" required capture="environment"
                                       class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-black hover:file:bg-gray-300">
                                <p class="text-[10px] text-red-500 mt-1">*Maksimal 5MB. Pastikan foto jelas.</p>
                            </div>

                            {{-- Input Catatan --}}
                            <div class="mb-6">
                                <label class="block text-sm font-bold text-gray-700 mb-2">Catatan Penerima (Wajib)</label>
                                <textarea name="delivery_notes" rows="2" required placeholder="Contoh: Diterima oleh Mas Budi (Security)"
                                          class="w-full border-gray-200 rounded-xl focus:ring-black focus:border-black text-sm"></textarea>
                            </div>

                            <button type="submit" class="w-full bg-green-500 text-white font-bold py-3.5 rounded-xl hover:bg-green-600 transition shadow-lg">
                                UPLOAD & SELESAIKAN
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        @empty
            <div class="bg-white border-2 border-dashed border-gray-200 rounded-3xl p-10 text-center">
                <div class="text-5xl mb-3">🌴</div>
                <h3 class="font-bold text-lg text-gray-700 mb-1">Tidak ada tugas!</h3>
                <p class="text-sm text-gray-500">Semua paket sudah terkirim. Waktunya istirahat.</p>
            </div>
        @endforelse

    </div>
</div>
@endsection