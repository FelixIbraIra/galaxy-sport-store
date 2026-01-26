<nav class="bg-white shadow px-6 py-4 flex justify-between">
    <a href="{{ route('home') }}">Galaxy Store</a>

    <div class="flex gap-4">
        <a href="{{ route('cart') }}">Cart</a>

        @auth
            <a href="{{ route('checkout') }}">Checkout</a>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endauth
    </div>
</nav>
