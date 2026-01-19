<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <h2 class="text-xl font-bold mb-4">Detail Adjustment Stok</h2>

    <ul class="space-y-2">
        <li><b>Produk:</b> {{ $movement->product->name }}</li>
        <li><b>User:</b> {{ $movement->user->name }}</li>

        <li><b>Stok sebelum:</b> {{ $movement->stock_before }}</li>
        <li><b>Stok sesudah:</b> {{ $movement->stock_after }}</li>
        <li><b>Selisih:</b> {{ $movement->difference }}</li>

        <li><b>Reason:</b> {{ ucfirst($movement->reason) }}</li>

        <li>
            <b>Catatan:</b><br>
            {{ $movement->note ?? '-' }}
        </li>

        <li><b>Tanggal:</b>
            {{ $movement->created_at->translatedFormat('d F Y H:i') }}
        </li>
    </ul>
</body>
</html>