@extends('layouts.front') 
@section('title', 'Tambah Alamat')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white p-8 shadow rounded">
        <h1 class="text-2xl font-bold mb-6">Tambah Alamat Pengiriman</h1>

        <form action="{{ route('address.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block font-bold mb-2">Nama Penerima</label>
                <input type="text" name="receiver_name" class="border w-full p-2 rounded" placeholder="Contoh: Felix" required>
            </div>

            <div class="mb-4">
                <label class="block font-bold mb-2">Nomor HP</label>
                <input type="text" name="phone" class="border w-full p-2 rounded" placeholder="0812..." required>
            </div>

            <div class="mb-4">
                <label class="block font-bold mb-2">Alamat Lengkap</label>
                <textarea name="address_detail" class="border w-full p-2 rounded" rows="3" placeholder="Jl. Sudirman No. 10..." required></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block font-bold mb-2">Kota</label>
                    <input type="text" name="city" class="border w-full p-2 rounded" placeholder="Jakarta Selatan" required>
                </div>
                <div>
                    <label class="block font-bold mb-2">Kode Pos</label>
                    <input type="text" name="postal_code" class="border w-full p-2 rounded" placeholder="12345" required>
                </div>
            </div>

            <button type="submit" class="bg-blue-600 text-white font-bold py-3 px-6 rounded w-full hover:bg-blue-700">
                SIMPAN & KEMBALI KE CHECKOUT
            </button>
        </form>
    </div>
</div>
@endsection