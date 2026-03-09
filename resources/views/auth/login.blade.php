@extends('layouts.front')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex">
    
    {{-- BAGIAN KIRI: GAMBAR (Hanya di Desktop) --}}
    <div class="hidden lg:block w-1/2 bg-cover bg-center relative" 
         style="background-image: url('assets/images/felix.jpg'); ">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="absolute bottom-20 left-10 text-white p-10">
            <h2 class="font-serif text-5xl font-bold mb-4">Welcome Back.</h2>
            <p class="text-xl opacity-90">Continue your journey to greatness with Galaxy Sport.</p>
        </div>
    </div>

    {{-- BAGIAN KANAN: FORM LOGIN --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center bg-galaxy-black text-white px-8 py-12">
        <div class="w-full max-w-md">
            
            {{-- Header Form --}}
            <div class="text-center mb-10">
                <a href="/" class="font-serif text-3xl font-bold tracking-widest text-white hover:text-galaxy-gold transition">
                    GALAXY<span class="text-galaxy-gold">STORE</span>
                </a>
                <p class="text-gray-400 mt-2">Log in to your account</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <input type="hidden" name="from" value="{{ request('from') }}">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-400 mb-2">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                           class="w-full bg-gray-900 border border-gray-800 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-galaxy-gold focus:ring-1 focus:ring-galaxy-gold transition duration-200 placeholder-gray-600"
                           placeholder="you@example.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-400 mb-2">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="w-full bg-gray-900 border border-gray-800 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-galaxy-gold focus:ring-1 focus:ring-galaxy-gold transition duration-200 placeholder-gray-600"
                           placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember" 
                               class="rounded border-gray-700 bg-gray-900 text-galaxy-gold shadow-sm focus:ring-galaxy-gold">
                        <span class="ms-2 text-sm text-gray-400">Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-galaxy-gold hover:text-white transition underline" href="{{ route('password.request') }}">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="w-full bg-white text-black font-bold py-3 rounded-full hover:bg-galaxy-gold transition duration-300 transform hover:-translate-y-1">
                    LOG IN
                </button>

                <div class="text-center mt-6 text-sm text-gray-500">
                    Don't have an account? 
                        <a href="{{ route('register', ['from' => request('from')]) }}" class="text-white font-bold hover:text-galaxy-gold transition">
                        Register here
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection