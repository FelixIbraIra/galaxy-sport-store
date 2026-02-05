@extends('layouts.front')

@section('content')
    {{-- Kita panggil "Tukang Sulap" (Livewire) di sini --}}
    {{-- Kita kirim data kategori (misal: Football) ke dia --}}
    @livewire('category-product', ['category' => $category])
@endsection