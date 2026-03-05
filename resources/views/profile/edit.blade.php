@extends('layouts.front')

@section('title', 'My Profile')

@section('content')

{{-- SETUP ALPINE JS UNTUK TABS --}}
<div x-data="{ activeTab: 'profile' }" class="min-h-screen bg-gray-50 py-8 md:py-12">
    <div class="container mx-auto px-4 max-w-5xl">

        {{-- 1. HEADER & NAVIGATION HUB --}}
        <div class="mb-10">
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <div>
                    <h1 class="font-montserrat text-3xl md:text-4xl font-extrabold text-galaxy-black">My Dashboard</h1>
                    <p class="text-gray-500 mt-1">Manage your account and preferences.</p>
                </div>
                
                {{-- Tombol Home Kecil (Sesuai Request) --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-sm font-bold text-gray-500 hover:text-black transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    Back to Home
                </a>
            </div>

            {{-- MENU GRID (Navigasi Cepat) --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                {{-- Home Button --}}
                <a href="{{ route('home') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-black hover:shadow-md transition flex flex-col items-center justify-center gap-3 group">
                    <div class="w-12 h-12 rounded-full bg-gray-50 flex items-center justify-center group-hover:bg-black group-hover:text-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" />
                        </svg>
                    </div>
                    <span class="font-bold text-gray-700 group-hover:text-black">Shop Home</span>
                </a>

                {{-- My Orders --}}
                <a href="{{ route('front.orders.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-galaxy-gold hover:shadow-md transition flex flex-col items-center justify-center gap-3 group">
                    <div class="w-12 h-12 rounded-full bg-gray-50 flex items-center justify-center group-hover:bg-galaxy-gold group-hover:text-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                    </div>
                    <span class="font-bold text-gray-700 group-hover:text-galaxy-gold">My Orders</span>
                </a>

                {{-- Cart --}}
                <a href="{{ route('cart.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-black hover:shadow-md transition flex flex-col items-center justify-center gap-3 group">
                    <div class="w-12 h-12 rounded-full bg-gray-50 flex items-center justify-center group-hover:bg-black group-hover:text-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                        </svg>
                    </div>
                    <span class="font-bold text-gray-700 group-hover:text-black">My Cart</span>
                </a>

                {{-- Logout Button --}}
                <form method="POST" action="{{ route('logout') }}" class="block h-full">
                    @csrf
                    <button type="submit" class="w-full h-full bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-red-500 hover:shadow-md transition flex flex-col items-center justify-center gap-3 group cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center group-hover:bg-red-500 group-hover:text-white transition text-red-500">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                            </svg>
                        </div>
                        <span class="font-bold text-gray-700 group-hover:text-red-500">Log Out</span>
                    </button>
                </form>
            </div>
        </div>

        {{-- 2. MODERN TABS LAYOUT --}}
        <div class="flex flex-col md:flex-row gap-8">
            
            {{-- SIDEBAR TABS (Desktop) / TOP TABS (Mobile) --}}
            <div class="w-full md:w-1/4">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-2 overflow-hidden sticky top-24">
                    <nav class="flex md:flex-col space-x-2 md:space-x-0 md:space-y-1 overflow-x-auto no-scrollbar">
                        {{-- Tab 1: Profile --}}
                        <button @click="activeTab = 'profile'" 
                                :class="activeTab === 'profile' ? 'bg-galaxy-black text-white' : 'text-gray-600 hover:bg-gray-50'"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition w-full whitespace-nowrap">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            Profile Details
                        </button>

                        {{-- Tab 2: Addresses (BARU!) --}}
                        <button @click="activeTab = 'addresses'" 
                                :class="activeTab === 'addresses' ? 'bg-galaxy-black text-white' : 'text-gray-600 hover:bg-gray-50'"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition w-full whitespace-nowrap">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            My Addresses
                        </button>

                        {{-- Tab 3: Security --}}
                        <button @click="activeTab = 'security'" 
                                :class="activeTab === 'security' ? 'bg-galaxy-black text-white' : 'text-gray-600 hover:bg-gray-50'"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition w-full whitespace-nowrap">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                            </svg>
                            Security & Password
                        </button>
                    </nav>
                </div>
            </div>

            {{-- CONTENT AREA --}}
            <div class="w-full md:w-3/4">
                
                {{-- TAB 1: PROFILE --}}
                <div x-show="activeTab === 'profile'" x-transition.opacity class="space-y-6">
                    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold mb-6">Profile Information</h2>
                        <div class="max-w-xl">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>
                </div>

                {{-- TAB 2: ADDRESSES (LIST DARI DATABASE) --}}
                <div x-show="activeTab === 'addresses'" x-transition.opacity class="space-y-6" style="display: none;">
                    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-bold">Saved Addresses</h2>
                            <button class="text-sm font-bold text-galaxy-gold hover:text-black hover:underline"><a href="{{ route('address.create', ['from' => 'profile']) }}">+ Add New Address</a></button>
                        </div>

                        {{-- Loop Addresses --}}
                        <div class="space-y-4">
                            @if(Auth::user()->addresses && Auth::user()->addresses->count() > 0)
                                @foreach(Auth::user()->addresses as $address)
                                    <div class="p-4 border border-gray-200 rounded-xl flex justify-between items-start {{ $address->is_default ? 'bg-yellow-50 border-yellow-200' : '' }}">
                                        <div>
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="font-bold text-gray-900">{{ $address->receiver_name }}</span>
                                                @if($address->is_default)
                                                    <span class="bg-galaxy-gold text-black text-[10px] font-bold px-2 py-0.5 rounded-full">DEFAULT</span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-600">{{ $address->phone }}</p>
                                            <p class="text-sm text-gray-600 mt-1">
                                                {{ $address->address_detail }}, {{ $address->city }}, {{ $address->postal_code }}
                                            </p>
                                        </div>
                                    <div class="flex gap-3 text-sm font-bold mt-3 md:mt-0">
                                        <a href="{{ route('address.edit', [$address->id, 'from' => 'profile']) }}" class="text-gray-400 hover:text-black">Edit</a>
                                        
                                        <form action="{{ route('address.destroy', $address->id) }}" method="POST" onsubmit="return confirm('Hapus alamat ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-600">Delete</button>
                                        </form>
                                    </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center py-10 text-gray-400">
                                    <p>You haven't saved any addresses yet.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- TAB 3: SECURITY (GABUNGAN PASSWORD & DELETE) --}}
                <div x-show="activeTab === 'security'" x-transition.opacity class="space-y-6" style="display: none;">
                    
                    {{-- Change Password --}}
                    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold mb-6">Update Password</h2>
                        <div class="max-w-xl">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    {{-- Delete Account --}}
                    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-red-100 bg-red-50/50">
                        <h2 class="text-xl font-bold text-red-600 mb-2">Danger Zone</h2>
                        <div class="max-w-xl">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection