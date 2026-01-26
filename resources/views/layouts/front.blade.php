<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Galaxy Store</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="..."> <div class="container mx-auto px-4 mt-4">
        {{-- Menampilkan Pesan SUKSES --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Berhasil!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Menampilkan Pesan ERROR (Misal: Stok habis) --}}
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Gagal!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        {{-- Menampilkan Error Validasi (Misal: Lupa pilih size) --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
    @yield('content')

</body>
</html>
