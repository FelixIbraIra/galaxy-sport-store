<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50">
    
    {{-- LOGIKA PENGHITUNG KERANJANG --}}
    @php
        $cartCount = 0;
        if(Auth::check()){
            // Cari keranjang user
            $myCart = \App\Models\Cart::where('user_id', Auth::id())->first();
            if($myCart){
                // Hitung jumlah item unik (baris)
                $cartCount = $myCart->items->count();
                // Opsi lain: $myCart->items->sum('quantity'); // jika ingin hitung total pcs
            }
        }
    @endphp

    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-20">
            
            {{-- 1. LOGO --}}
            <a href="{{ route('home') }}" class="font-serif text-2xl font-bold tracking-widest text-galaxy-black hover:opacity-80 transition">
                GALAXY<span class="text-galaxy-gold">STORE</span>
            </a>

            {{-- 2. MENU UTAMA (Desktop) --}}
            <div class="hidden md:flex items-center gap-8">
                
                {{-- Link: HOME --}}
                <a href="{{ route('home') }}" 
                   class="text-sm font-bold uppercase tracking-wide transition duration-300 
                   {{ request()->routeIs('home') ? 'text-galaxy-gold' : 'text-galaxy-black hover:text-galaxy-gold' }}">
                    Home
                </a>

                {{-- Link: CART (DENGAN BADGE) --}}
                <a href="{{ route('cart.index') }}" 
                   class="relative text-sm font-bold uppercase tracking-wide transition duration-300 group
                   {{ request()->routeIs('cart.index') ? 'text-galaxy-gold' : 'text-galaxy-black hover:text-galaxy-gold' }}">
                    Cart
                    
                    {{-- Badge Angka --}}
                    @if($cartCount > 0)
                        <span class="absolute -top-3 -right-5 bg-red-600 text-white text-[10px] font-bold px-2  rounded-full shadow-sm group-hover:bg-red-700 transition">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                @auth
                    {{-- Link: MY ORDERS --}}
                    <a href="{{ route('front.orders.index') }}" 
                       class="text-sm font-bold uppercase tracking-wide transition duration-300 
                       {{ request()->routeIs('front.orders.index*') || request()->routeIs('front.orders.show') ? 'text-galaxy-gold' : 'text-galaxy-black hover:text-galaxy-gold' }}">
                        My Orders
                    </a>

                    {{-- User & Logout --}}
                    <div class="relative ml-4 flex items-center gap-4 pl-4 border-l border-gray-200">
                        <span class="text-xs font-bold text-gray-400 uppercase">
                            Hi, {{ Auth::user()->name }}
                        </span>
                        
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm font-bold uppercase tracking-wide text-red-500 hover:text-red-700 transition duration-300">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    {{-- Guest: Login/Register --}}
                    <div class="flex items-center gap-4 pl-4 border-l border-gray-200">
                        <a href="{{ route('login') }}" class="text-sm font-bold uppercase tracking-wide text-galaxy-black hover:text-galaxy-gold transition duration-300">
                            Log In
                        </a>
                        <a href="{{ route('register') }}" class="text-sm font-bold uppercase tracking-wide px-6 py-2 bg-galaxy-black text-white rounded-full hover:bg-galaxy-gold hover:text-galaxy-black transition duration-300 shadow-md">
                            Register
                        </a>
                    </div>
                @endauth
            </div>

            {{-- 3. MOBILE MENU BUTTON --}}
            <div class="-mr-2 flex items-center md:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- 4. MOBILE MENU DROPDOWN --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden border-t border-gray-100 bg-white">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <a href="{{ route('home') }}" class="block py-2 text-base font-bold text-gray-700 hover:text-galaxy-gold">Home</a>
            
            <a href="{{ route('cart.index') }}" class="flex items-center justify-between py-2 text-base font-bold text-gray-700 hover:text-galaxy-gold">
                <span>Cart</span>
                @if($cartCount > 0)
                    <span class="bg-red-600 text-white text-xs font-bold px-1 py-1 rounded-full">
                        {{ $cartCount }} Items
                    </span>
                @endif
            </a>

            @auth
                <a href="{{ route('front.orders.index') }}" class="block py-2 text-base font-bold text-gray-700 hover:text-galaxy-gold">My Orders</a>
                <form method="POST" action="{{ route('logout') }}" class="mt-4 border-t pt-4">
                    @csrf
                    <button type="submit" class="block w-full text-left py-2 text-base font-bold text-red-500">
                        Logout
                    </button>
                </form>
            @else
                <div class="mt-4 border-t pt-4 flex flex-col gap-2">
                    <a href="{{ route('login') }}" class="block py-2 text-base font-bold text-gray-700">Log In</a>
                    <a href="{{ route('register') }}" class="block py-2 text-base font-bold text-galaxy-gold">Register</a>
                </div>
            @endauth
        </div>
    </div>
</nav>