<nav x-data="{ openGuestMenu: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50">
    
    {{-- LOGIKA HITUNG KERANJANG --}}
    @php
        $cartCount = 0;
        if(Auth::check()){
            $myCart = \App\Models\Cart::where('user_id', Auth::id())->first();
            if($myCart){
                $cartCount = $myCart->items->count();
            }
        }
    @endphp

    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16 md:h-20">
            
            {{-- =========================================================
                 1. LOGO (KIRI)
                 Mobile: Font Lebih Kecil (text-xl)
                 Desktop: Font Besar (text-2xl)
               ========================================================= --}}
            <a href="{{ route('home') }}" style="font-family: 'Montserrat', sans-serif !important;" class="font-bold tracking-widest text-galaxy-black hover:opacity-80 transition flex items-center gap-1">
                {{-- Di HP teksnya 'GALAXY' saja biar hemat tempat, atau font dikecilin --}}
                <span class="text-xl md:text-2xl">GALAXY<span class="text-galaxy-gold">STORE</span></span>
            </a>
            <livewire:front.search-navbar />
            {{-- =========================================================
                 2. MENU DESKTOP (Tengah - Hanya muncul di Laptop)
               ========================================================= --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-sm font-bold uppercase tracking-wide {{ request()->routeIs('home') ? 'text-galaxy-gold' : 'text-galaxy-black hover:text-galaxy-gold' }}">Home</a>
                
                {{-- Cart Desktop --}}
                <a href="{{ route('cart.index') }}" class="relative text-sm font-bold uppercase tracking-wide group {{ request()->routeIs('cart.index') ? 'text-galaxy-gold' : 'text-galaxy-black hover:text-galaxy-gold' }}">
                    Cart
                    @if($cartCount > 0)
                        <span class="absolute -top-3 -right-4 bg-red-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                @auth
                    <a href="{{ route('front.orders.index') }}" class="text-sm font-bold uppercase tracking-wide {{ request()->routeIs('front.orders*') ? 'text-galaxy-gold' : 'text-galaxy-black hover:text-galaxy-gold' }}">My Orders</a>
                    
                    {{-- User & Logout Desktop --}}
                    <div class="ml-4 flex items-center gap-4 pl-4 border-l border-gray-200">
                        <a href="{{ route('profile.edit') }}" class="text-xs font-bold text-gray-400 uppercase hover:text-black">Hi, {{ Auth::user()->name }}</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm font-bold uppercase text-red-500 hover:text-red-700">Logout</button>
                        </form>
                    </div>
                @else
                    <div class="flex items-center gap-4 pl-4 border-l border-gray-200">
                        <a href="{{ route('login') }}" class="text-sm font-bold uppercase text-galaxy-black hover:text-galaxy-gold">Log In</a>
                        <a href="{{ route('register') }}" class="text-sm font-bold uppercase px-6 py-2 bg-galaxy-black text-white rounded-full hover:bg-galaxy-gold hover:text-galaxy-black transition shadow-md">Register</a>
                    </div>
                @endauth
            </div>

            {{-- =========================================================
                 3. MENU MOBILE (Kanan - Ikon Berjajar)
                 Pengganti Hamburger Menu
               ========================================================= --}}
            <div class="flex items-center gap-1 md:hidden">
                
                {{-- A. ICON HOME --}}
                <a href="{{ route('home') }}" class="p-2 text-gray-600 hover:text-black transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                </a>

                {{-- B. ICON CART (Dengan Badge Merah) --}}
                <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-600 hover:text-black transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                    @if($cartCount > 0)
                        <span class="absolute top-0 right-0 bg-red-600 text-white text-[10px] font-bold  h-4 w-4 flex items-center justify-center rounded-full border border-white">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                {{-- C. ICON ORDERS (Hanya jika Login) --}}
                @auth
                <a href="{{ route('front.orders.index') }}" class="p-2 text-gray-600 hover:text-black transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                </a>
                @endauth

                {{-- D. ICON PROFILE (Logic Beda Guest vs Auth) --}}
                <div class="relative">
                    @auth
                        {{-- SUDAH LOGIN: Link ke Halaman Profile/Dashboard --}}
                        {{-- Pastikan route 'profile.edit' atau 'dashboard' ada --}}
                        <a href="{{ route('profile.edit') }}" class="block p-2 text-gray-600 hover:text-black transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </a>
                    @else
                        {{-- BELUM LOGIN: Dropdown Kecil (Login/Register) --}}
                        <button @click="openGuestMenu = !openGuestMenu" @click.away="openGuestMenu = false" class="p-2 text-gray-600 hover:text-black transition focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </button>

                        {{-- Dropdown Menu untuk Guest --}}
                        <div x-show="openGuestMenu" 
                             class="absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-xl border border-gray-100 py-2 z-50 origin-top-right"
                             style="display: none;">
                            <a href="{{ route('login') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 font-bold">Log In</a>
                            <a href="{{ route('register') }}" class="block px-4 py-2 text-sm text-galaxy-gold hover:bg-gray-50 font-bold">Register</a>
                        </div>
                    @endauth
                </div>

            </div>

        </div>
    </div>
</nav>