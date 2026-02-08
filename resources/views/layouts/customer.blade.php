<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'Store') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body
    x-data="{
        cartCount: {{ count(session('cart', [])) }},
        totalQty: {{ array_sum(session('cart', [])) }}
    }"
    @cart-updated.window="
        cartCount = Object.keys($event.detail.fullCart).length;
        totalQty = $event.detail.total;
    "
    class="bg-gray-50 min-h-screen"
>

<!-- ================= HEADER ================= -->
<header class="sticky top-0 z-50 bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">

        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-xl text-orange-600">
            🛒 <span>MyStore</span>
        </a>

        <!-- Menu -->
        <nav class="flex items-center gap-6 text-sm font-semibold text-gray-700">
            <a href="{{ route('home') }}" class="hover:text-orange-600 transition">Home</a>
            <a href="{{ route('cart') }}" class="hover:text-orange-600 transition">Cart</a>
        </nav>
    </div>
</header>

<!-- ================= FLOATING CART ================= -->
<div
    x-show="cartCount > 0"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="translate-y-20 opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100"
    class="fixed bottom-8 left-0 right-0 z-[60] flex justify-center px-4 pointer-events-none">

    <a href="{{ route('cart') }}"
        class="pointer-events-auto flex items-center justify-between bg-orange-600 text-white px-6 py-4 rounded-2xl shadow-[0_20px_50px_rgba(234,88,12,0.3)] hover:bg-orange-700 transition-all hover:scale-[1.02] active:scale-95 w-full max-w-lg border border-orange-400/30">

        <div class="flex items-center gap-4">
            <div class="relative bg-orange-500 p-2 rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span x-text="cartCount"
                    class="absolute -top-2 -right-2 bg-white text-orange-600 text-[11px] font-black px-2 py-0.5 rounded-full ring-2 ring-orange-600">
                </span>
            </div>

            <div class="flex flex-col">
                <span class="text-xs text-orange-100 font-medium">Ringkasan Pesanan</span>
                <span class="font-bold text-lg leading-tight"
                    x-text="cartCount + ' Jenis Menu Terpilih'"></span>
            </div>
        </div>

        <div class="flex items-center gap-2 font-bold bg-white/20 py-2 px-5 rounded-xl backdrop-blur-sm text-sm">
            Selesaikan Order →
        </div>
    </a>
</div>

<!-- ================= CONTENT ================= -->
<main class="py-8">
    @yield('content')
</main>

</body>
</html>
