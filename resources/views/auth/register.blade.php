@extends('layouts.front')

@section('title', 'Register')

@section('content')
<div class="min-h-screen flex">
    
    {{-- BAGIAN KIRI: GAMBAR (Hanya di Desktop) - Gambar Berbeda --}}
    <div class="hidden lg:block w-1/2 bg-cover bg-center relative" 
         style="background-image: url('https://images.unsplash.com/photo-1556906781-9a412961c28c?q=80&w=1920&auto=format&fit=crop');">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute bottom-20 left-10 text-white p-10">
            <h2 class="font-serif text-5xl font-bold mb-4">Join the Squad.</h2>
            <p class="text-xl opacity-90">Create an account to track orders and get exclusive offers.</p>
        </div>
    </div>

    {{-- BAGIAN KANAN: FORM REGISTER --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center bg-galaxy-black text-white px-8 py-12">
        <div class="w-full max-w-md">
            
            {{-- Header Form --}}
            <div class="text-center mb-8">
                <a href="/" class="font-serif text-3xl font-bold tracking-widest text-white hover:text-galaxy-gold transition">
                    GALAXY<span class="text-galaxy-gold">STORE</span>
                </a>
                <h3 class="text-2xl font-bold mt-6">Create Account</h3>
                <p class="text-gray-400 text-sm">Join us and start shopping today</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="from" value="{{ request('from') }}">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-400 mb-2">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus 
                           class="w-full bg-gray-900 border border-gray-800 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-galaxy-gold focus:ring-1 focus:ring-galaxy-gold transition duration-200"
                           placeholder="John Doe">
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-sm" />
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-400 mb-2">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required 
                           class="w-full bg-gray-900 border border-gray-800 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-galaxy-gold focus:ring-1 focus:ring-galaxy-gold transition duration-200"
                           placeholder="you@example.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-400 mb-2">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           class="w-full bg-gray-900 border border-gray-800 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-galaxy-gold focus:ring-1 focus:ring-galaxy-gold transition duration-200"
                           placeholder="Min. 8 characters">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-400 mb-2">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required 
                           class="w-full bg-gray-900 border border-gray-800 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-galaxy-gold focus:ring-1 focus:ring-galaxy-gold transition duration-200"
                           placeholder="Retype password">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500 text-sm" />
                </div>

                <button type="submit" class="w-full bg-galaxy-gold text-black font-bold py-3 rounded-full hover:bg-white transition duration-300 transform hover:-translate-y-1 mt-4">
                    CREATE ACCOUNT
                </button>

                <div class="text-center mt-6 text-sm text-gray-500">
                    Already have an account? 
                   <a href="{{ route('login', ['from' => request('from')]) }}" class="text-white font-bold hover:text-galaxy-gold transition">
                        Log in
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection