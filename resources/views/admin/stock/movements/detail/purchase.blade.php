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
    <style>
        @media print {
            .no-print { display: none; }
            body { background-color: white; padding: 0; }
        }
    </style>
</head>

@php
    $subtotal = $movement->qty * $movement->product->price_sell;
    $taxRate = 0.11;
    $tax = $subtotal * $taxRate;
    $total = $subtotal - $tax;
@endphp

<body class="font-sans antialiased bg-gray-50">
<div class="fixed top-4 left-4 no-print">
    <a href="javascript:history.back()" 
       class="flex items-center gap-2 bg-white hover:bg-gray-100 text-gray-700 px-4 py-2 rounded-full shadow-md border border-gray-200 transition duration-300 group">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        <span class="font-medium text-sm">Kembali</span>
    </a>
</div>

<div class="max-w-4xl mx-auto bg-white p-8 shadow-lg rounded-lg m-5">
        <div class="flex justify-between items-start border-b pb-8">
            <div>
                <h1 class="text-3xl font-bold text-blue-600 uppercase">Invoice</h1>
                {{-- <p class="text-gray-500 mt-1">Nomor: #INV-2024001</p> --}}
                <p class="text-gray-500">Tanggal: {{ $movement->created_at->translatedFormat('d F Y') }}</p>
            </div>
            <div class="text-right">
                <h2 class="font-bold text-xl">Toko Maju Jaya</h2>
                <p class="text-gray-600">Jl. Teknologi No. 404</p>
                <p class="text-gray-600">Jakarta, Indonesia</p>
                <p class="text-gray-600">Telp: 0812-3456-7890</p>
            </div>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-4">
            <div>
                <h3 class="font-semibold text-gray-700">Ditagih Ke:</h3>
                <p class="text-gray-600 font-medium">---</p>
                <p class="text-gray-500">Jl. Melati No. 12, Bandung</p>
                <p class="text-gray-500">budi@email.com</p>
            </div>
            <div class="text-right">
                <h3 class="font-semibold text-gray-700">Metode Pembayaran:</h3>
                <p class="text-gray-600">Transfer Bank - BCA</p>
                <p class="text-gray-500">A/N Toko Maju Jaya</p>
                <p class="text-gray-500">No. Rek: 123456789</p>
            </div>
        </div>

        <div class="mt-10 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-3 font-semibold text-gray-700 border-b">Deskripsi Barang</th>
                        <th class="p-3 font-semibold text-gray-700 border-b text-center">Qty</th>
                        <th class="p-3 font-semibold text-gray-700 border-b text-right">Harga Satuan</th>
                        <th class="p-3 font-semibold text-gray-700 border-b text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="p-3 border-b text-gray-600">{{ $movement->product->name }}</td>
                        <td class="p-3 border-b text-center text-gray-600">{{ $movement->qty }}</td>
                        <td class="p-3 border-b text-right text-gray-600">Rp {{ number_format($movement->product->price_sell) }}</td>
                        <td class="p-3 border-b text-right text-gray-600 font-medium">Rp {{ number_format($movement->qty * $movement->product->price_sell) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-end">
            <div class="w-full md:w-1/3">
                <div class="flex justify-between py-2 text-gray-600">
                    <span>Subtotal:</span>
                    <span>Rp {{ number_format($subtotal) }}</span>
                </div>
                <div class="flex justify-between py-2 text-gray-600 border-b">
                    <span>Pajak (11%):</span>
                    <span>Rp {{ number_format($tax) }}</span>
                </div>
                <div class="flex justify-between py-3 text-xl font-bold text-gray-800">
                    <span>Total:</span>
                    <span class="text-blue-600">Rp {{ number_format($subtotal - $tax) }}</span>
                </div>
            </div>
        </div>

        <div class="mt-16 border-t pt-8 text-center text-gray-500 text-sm">
            <p>Terima kasih atas kepercayaan Anda bertransaksi dengan kami.</p>
            <p class="mt-1 font-semibold italic text-blue-500">"Kepuasan Anda adalah prioritas kami"</p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto mt-6 text-right no-print mb-5">
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow transition font-medium">
            Cetak Nota
        </button>
    </div>

    <style>
        @media print {
            .no-print { display: none; }
            body { background-color: white; padding: 0; }
            .shadow-lg { shadow: none; }
        }
    </style>
</body>
</html>