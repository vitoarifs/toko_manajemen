<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Store Management</title>
</head>
<body class="bg-gray-50 text-gray-800">
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            @php
                $store = \App\Models\StoreSetting::first();
            @endphp
            <div class="flex items-center space-x-3">
                <a href="{{ route('home') }}">
                    <x-application-logo class="h-9 w-auto text-gray-800" />
                </a>
                <span class="h-6 w-px bg-gray-300"></span> <h1 class="text-lg font-semibold text-gray-700 hover:text-indigo-600 transition-colors">
                    {{ $store?->store_name ?? 'My Store' }}
                </h1>
            </div>
            <div class="space-x-6 flex items-center">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
                <a href="{{ route('cart') }}" class="relative inline-block">
                    <span>Cart</span>
                    <span class="absolute -top-2 -right-3 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full">3</span>
                </a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-6 py-8">
        @yield('content')
    </main>
</body>
</html>