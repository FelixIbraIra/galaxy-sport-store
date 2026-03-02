<div x-data="{ mobileSearchOpen: false }" class="flex-1 max-w-md mx-4">
    
    {{-- =========================================================
         1. VERSI DESKTOP (Selalu Muncul di Layar Besar)
       ========================================================= --}}
    <div class="hidden md:block relative" x-data="{ open: false }">
        <div class="relative">
            <input 
                wire:model.live.debounce.300ms="search"
                @focus="open = true"
                @click.away="open = false"
                wire:keydown.enter="goToSearch"
                type="text" 
                placeholder="Search products..." 
                class="w-full bg-gray-100 border-none rounded-full py-2 px-10 text-sm focus:ring-2 focus:ring-galaxy-gold transition"
            >
            <div class="absolute left-3 top-2.5 text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </div>
            <div wire:loading class="absolute right-3 top-2.5">
                <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-galaxy-gold"></div>
            </div>
        </div>

        {{-- Dropdown Hasil Desktop --}}
        @if(strlen($search) >= 2)
        <div x-show="open" x-transition class="absolute mt-2 w-full bg-white rounded-xl shadow-2xl border border-gray-100 overflow-hidden z-[100]">
            @forelse($results as $product)
                <a href="{{ route('product.detail', $product->slug) }}" class="flex items-center gap-3 p-3 hover:bg-gray-50 transition border-b border-gray-50 last:border-none">
                    <img src="{{ asset('storage/' . $product->thumbnail) }}" class="w-10 h-10 object-cover rounded-lg">
                    <div>
                        <p class="text-sm font-bold text-gray-900 line-clamp-1">{{ $product->name }}</p>
                        <p class="text-xs text-galaxy-gold font-semibold">Rp {{ number_format($product->base_price, 0, ',', '.') }}</p>
                    </div>
                </a>
            @empty
                <div class="p-4 text-center text-sm text-gray-500 italic">No products found.</div>
            @endforelse
            @if(count($results) > 0)
                <button wire:click="goToSearch" class="w-full py-2 bg-gray-50 text-[10px] font-bold text-gray-500 hover:text-black transition">VIEW ALL RESULTS →</button>
            @endif
        </div>
        @endif
    </div>

    {{-- =========================================================
         2. VERSI MOBILE (Hanya Ikon, Klik untuk Muncul Bar)
       ========================================================= --}}
    <div class="md:hidden flex justify-end items-center">
        {{-- Ikon Kaca Pembesar (Trigger) --}}
        <button @click="mobileSearchOpen = !mobileSearchOpen; if(mobileSearchOpen) $nextTick(() => $refs.mobileInput.focus())" 
                class="p-2 text-gray-600 hover:text-black transition">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
        </button>

        {{-- Input Bar yang muncul dari atas --}}
        <div x-show="mobileSearchOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="absolute top-16 left-0 w-full bg-white p-4 shadow-lg border-b z-50">
            <div class="relative">
                <input 
                    wire:model.live.debounce.300ms="search"
                    wire:keydown.enter="goToSearch"
                    type="text" 
                    placeholder="Search gear..." 
                    class="w-full bg-gray-100 border-none rounded-lg py-3 px-4 text-sm focus:ring-galaxy-gold"
                    x-ref="mobileInput"
                >
                <button @click="mobileSearchOpen = false" class="absolute right-3 top-3 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            
            {{-- Hasil Mini di Mobile --}}
            @if(strlen($search) >= 2)
            <div class="mt-2 bg-white rounded-lg max-h-60 overflow-y-auto">
                @foreach($results as $product)
                    <a href="{{ route('product.detail', $product->slug) }}" class="flex items-center gap-3 p-2 border-b">
                        <img src="{{ asset('storage/' . $product->thumbnail) }}" class="w-8 h-8 object-cover rounded">
                        <span class="text-xs font-bold truncate">{{ $product->name }}</span>
                    </a>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>