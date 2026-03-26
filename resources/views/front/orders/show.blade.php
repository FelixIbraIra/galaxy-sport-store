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
                    
                    {{-- PELINDUNG UTAMA: CEK APAKAH INI PESANAN KLONINGAN (Rp 0) --}}
                    @if($order->total_amount == 0)
                        
                        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-5 text-center shadow-sm">
                            <p class="text-sm text-blue-700 font-bold uppercase tracking-wide">📦 Pesanan Pengganti</p>
                            <p class="text-xs text-blue-600 mt-2">Ini adalah barang pengganti dari proses retur sebelumnya. Barang pengganti bersifat final dan tidak dapat diretur kembali.</p>
                        </div>

                    @else
                        {{-- JIKA PESANAN NORMAL (BUKAN RP 0), JALANKAN LOGIKA RETUR --}}
                        @php
                            // 1. Ambil waktu barang diterima
                            $deliveredDate = \Carbon\Carbon::parse($order->shipment->delivered_at);
                            // 2. Tentukan waktu kadaluarsa/deadline (Delivered + 3 Hari)
                            $deadline = $deliveredDate->copy()->addDays(3);
                            // 3. Cek validitas: Apakah sekarang belum lewat batas? (Dan pastikan delivered bukan di masa depan/nge-bug)
                            $isEligibleForReturn = now()->lessThanOrEqualTo($deadline) && $deliveredDate->lessThanOrEqualTo(now());
                            // 4. Hitung sisa hari secara absolut dari ujung ke ujung hari (startOfDay)
                            // Parameter 'false' agar menghasilkan minus jika sudah kadaluarsa (tidak rancu)
                            $daysLeft = (int) now()->startOfDay()->diffInDays($deadline->startOfDay(), false);
                            $hasReturn = $order->orderReturn; // Cek apakah sudah ada data retur
                        @endphp

                        <div class="mt-6 border-t border-gray-100 pt-6" x-data="{ openReturnModal: false }">
                            
                            @if($hasReturn)
                                {{-- TAMPILAN JIKA SUDAH MENGAJUKAN RETUR --}}
                                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-center">
                                    <p class="text-xs text-gray-500 mb-2 uppercase tracking-wide font-bold">Return Status</p>
                                    
                                    @if($hasReturn->status == 'pending')
                                        <span class="inline-block bg-yellow-100 text-yellow-700 font-bold px-3 py-1.5 rounded-full text-xs border border-yellow-200">
                                            ⏳ Waiting for Approval
                                        </span>
                                    @elseif($hasReturn->status == 'approved')
                                        <span class="inline-block bg-green-100 text-green-700 font-bold px-3 py-1.5 rounded-full text-xs border border-green-200">
                                            ✅ Retur Approved
                                        </span>
                                    @elseif($hasReturn->status == 'rejected')
                                        <span class="inline-block bg-red-100 text-red-700 font-bold px-3 py-1.5 rounded-full text-xs border border-red-200">
                                            ❌ Retur Cancelled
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
                                
                                {{-- 👇 UBAH BARIS TEKS SISA HARI INI 👇 --}}
                                <p class="text-[10px] text-center text-gray-400 mt-2 font-medium">Batas waktu retur: 
                                    <span class="text-galaxy-black font-bold">
                                        @if($daysLeft == 0)
                                            Hari terakhir! (Kadaluarsa besok)
                                        @else
                                            {{ $daysLeft }} hari lagi
                                        @endif
                                    </span>
                                </p>

                            {{-- MODAL POP-UP FORM RETUR --}}
                            <div x-show="openReturnModal" style="display: none;" class="fixed inset-0 z-9999 flex items-center justify-center bg-black/60 backdrop-blur-sm px-2 mt-20">
                                <div @click.away="openReturnModal = false" 
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0 translate-y-8"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     class="bg-white w-full max-w-md p-6 rounded-[30px] shadow-2xl relative max-h-[80vh] overflow-y-auto custom-scrollbar text-left">
                                    
                                    <div class="flex justify-between items-center mb-5 border-b border-gray-100 pb-3">
                                        <h2 class="font-bold text-lg text-galaxy-black">Pengajuan Retur</h2>
                                        <button type="button" @click="openReturnModal = false" class="text-gray-400 hover:text-red-500 font-bold text-2xl leading-none">&times;</button>
                                    </div>

                                    <form action="{{ route('orders.return', $order->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        
                                        <div class="mb-5 bg-yellow-50 p-4 rounded-xl border border-yellow-100 text-xs text-yellow-700 leading-relaxed">
                                            <strong>Syarat & Ketentuan:</strong> Pilih produk yang ingin diretur beserta jumlahnya. Wajib melampirkan foto/video bukti kerusakan (Maks. 5 File).
                                        </div>

                                        {{-- BARU: DAFTAR PRODUK UNTUK DIRETUR SEBAGIAN --}}
                                        <div class="mb-4">
                                            <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Produk & Jumlah</label>
                                            <div class="space-y-3 max-h-48 overflow-y-auto pr-2 custom-scrollbar border border-gray-100 p-2 rounded-xl bg-gray-50/50">
                                                
                                                @foreach($order->items as $item)
                                                <div class="flex items-center justify-between bg-white p-3 rounded-lg border border-gray-200 shadow-sm hover:border-galaxy-gold transition">
                                                    
                                                    <div class="flex items-center gap-3">
                                                        {{-- Checkbox --}}
                                                        <input type="checkbox" name="return_items[]" value="{{ $item->id }}" 
                                                               id="item-{{ $item->id }}" 
                                                               class="w-5 h-5 rounded border-gray-300 text-galaxy-black focus:ring-galaxy-gold cursor-pointer"
                                                               onchange="
                                                                    let qtyInput = document.getElementById('qty-{{ $item->id }}');
                                                                    qtyInput.disabled = !this.checked; 
                                                                    if(!this.checked) qtyInput.value = ''; 
                                                                    else qtyInput.value = '1';
                                                               ">
                                                        
                                                        <label for="item-{{ $item->id }}" class="text-sm font-bold text-galaxy-black cursor-pointer leading-tight">
                                                            {{ $item->productVariant->product->name }} <br>
                                                            <span class="text-xs text-gray-500 font-normal">
                                                                Size: {{ $item->productVariant->size }} | Maks: <span class="font-bold text-black">{{ $item->quantity }} pcs</span>
                                                            </span>
                                                        </label>
                                                    </div>

                                                    {{-- Input QTY --}}
                                                    <div>
                                                        <input type="number" name="return_qty[{{ $item->id }}]" id="qty-{{ $item->id }}" 
                                                               min="1" max="{{ $item->quantity }}" disabled placeholder="Qty"
                                                               class="w-16 text-center text-sm border-gray-300 rounded-lg focus:ring-galaxy-black focus:border-galaxy-black disabled:bg-gray-100 disabled:text-gray-400 disabled:cursor-not-allowed">
                                                    </div>
                                                </div>
                                                @endforeach

                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label class="block text-sm font-bold text-gray-700 mb-2">Alasan Retur (Min. 10 Karakter)</label>
                                            <textarea name="reason" rows="3" required minlength="10" placeholder="Contoh: Sepatu sebelah kiri ada cacat sobek di bagian depan..."
                                                      class="w-full border-gray-200 rounded-xl focus:ring-black focus:border-black text-sm"></textarea>
                                        </div>

                                        {{-- BARU: KOMPONEN UPLOAD FILE DINAMIS ALPINE.JS --}}
                                        <div class="mb-6" x-data="returnFileUpload()">
                                            <label class="block text-sm font-bold text-gray-700 mb-2">Upload Bukti (Maks. 5 File)</label>
                                            
                                            {{-- Input Asli (Hidden, yang dikirim ke Controller saat Submit) --}}
                                            <input type="file" name="proof_files[]" x-ref="realFileInput" multiple class="hidden">
                                            
                                            {{-- Input Palsu (Hidden, hanya untuk trigger membuka jendela file) --}}
                                            <input type="file" x-ref="dummyInput" accept="image/jpeg,image/png,image/jpg,video/mp4" multiple class="hidden" @change="addFiles($event)">

                                            {{-- Tombol Custom (Berubah Teks Sesuai Jumlah File) --}}
                                            <button type="button" @click="$refs.dummyInput.click()" 
                                                    x-show="files.length < 5"
                                                    class="w-full border-2 border-dashed border-gray-300 rounded-xl py-6 flex flex-col items-center justify-center hover:bg-gray-50 hover:border-galaxy-black transition cursor-pointer group mb-2">
                                                
                                                <svg class="w-8 h-8 text-gray-400 group-hover:text-galaxy-black mb-2 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                </svg>
                                                
                                                <span class="text-sm font-bold text-galaxy-black" x-text="files.length > 0 ? 'Tambah Bukti Lainnya' : 'Pilih Foto/Video Bukti'"></span>
                                                <span class="text-[10px] text-gray-400 mt-1" x-text="files.length + '/5 File Terpilih'"></span>
                                            </button>

                                            {{-- Pesan Peringatan Jika Kuota Penuh --}}
                                            <div x-show="files.length >= 5" style="display: none;" class="w-full bg-red-50 border border-red-100 rounded-xl p-3 text-center mb-2">
                                                <p class="text-xs font-bold text-red-600">Batas maksimal (5 file) telah tercapai.</p>
                                            </div>

                                            {{-- Daftar File yang Dipilih (Bisa Dilihat & Dihapus) --}}
                                            <div class="space-y-2 mt-3" x-show="files.length > 0" style="display: none;">
                                                <template x-for="(file, index) in files" :key="index">
                                                    <div class="flex items-center justify-between bg-white p-2 rounded-lg border border-gray-200 shadow-sm hover:border-galaxy-gold transition">
                                                        <div class="flex items-center gap-3 overflow-hidden">
                                                            
                                                            {{-- Preview Thumbnail (Bisa Diklik Untuk Buka Penuh) --}}
                                                            <a :href="file.preview" target="_blank" title="Klik untuk melihat" class="w-12 h-12 rounded bg-gray-100 overflow-hidden shrink-0 border border-gray-200 flex items-center justify-center hover:opacity-80 transition relative group/img">
                                                                
                                                                {{-- Ikon Mata Overlay saat di Hover --}}
                                                                <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition">
                                                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                                </div>

                                                                {{-- Jika Gambar --}}
                                                                <template x-if="file.type.startsWith('image/')">
                                                                    <img :src="file.preview" class="w-full h-full object-cover">
                                                                </template>
                                                                
                                                                {{-- Jika Video --}}
                                                                <template x-if="file.type.startsWith('video/')">
                                                                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zm12.553 1.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"></path></svg>
                                                                </template>
                                                            </a>

                                                            {{-- Info Nama File --}}
                                                            <div class="flex-1 min-w-0">
                                                                <p class="text-xs font-bold text-gray-800 truncate" x-text="file.name"></p>
                                                                <p class="text-[10px] text-gray-500" x-text="file.size + ' MB'"></p>
                                                            </div>
                                                        </div>
                                                        
                                                        {{-- Tombol Hapus (Silang Merah) --}}
                                                        <button type="button" @click="removeFile(index)" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition shrink-0 ml-2" title="Hapus File">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                        </button>
                                                    </div>
                                                </template>
                                            </div>
                                            <p class="text-[10px] text-gray-400 mt-2">*Format didukung: JPG, PNG, MP4. (Klik gambar di daftar untuk membuka tampilan penuh).</p>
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
                    @endif {{-- END IF TOTAL AMOUNT > 0 --}}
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
<script>
    function returnFileUpload() {
        return {
            files: [],
            dataTransfer: new DataTransfer(),
            
            addFiles(event) {
                const selectedFiles = Array.from(event.target.files);
                
                selectedFiles.forEach(file => {
                    // Cek limit 5 file
                    if (this.files.length >= 5) {
                        alert('Maksimal hanya 5 file bukti yang diperbolehkan.');
                        return; 
                    }
                    
                    // Cek ukuran file (Maks 20MB)
                    if (file.size > 20 * 1024 * 1024) {
                        alert('File ' + file.name + ' terlalu besar. Maksimal 20MB.');
                        return;
                    }

                    // Tambahkan ke UI dan Sistem internal kita
                    this.files.push({
                        name: file.name,
                        size: (file.size / 1024 / 1024).toFixed(2), 
                        type: file.type,
                        preview: URL.createObjectURL(file), // Generate link preview ajaib
                        fileObj: file
                    });
                });

                this.syncFiles();
                
                // Kosongkan input dummy agar pembeli bisa klik tombol lagi dan pilih file yang sama
                event.target.value = '';
            },

            removeFile(index) {
                this.files.splice(index, 1);
                this.syncFiles();
            },

            syncFiles() {
                // Konversi array JS kita kembali ke wujud DataTransfer agar bisa dibaca oleh <form> saat di-submit ke Controller
                this.dataTransfer = new DataTransfer();
                this.files.forEach(f => this.dataTransfer.items.add(f.fileObj));
                
                // Tembakkan isinya ke input hidden asli
                this.$refs.realFileInput.files = this.dataTransfer.files;
            }
        }
    }
</script>
@endsection