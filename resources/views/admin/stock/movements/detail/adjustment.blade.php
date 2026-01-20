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
<body class="bg-gray-50 p-6">

    <div class="fixed top-6 left-6 no-print">
        <a href="javascript:history.back()" class="flex items-center gap-2 bg-white hover:bg-gray-100 text-gray-800 px-4 py-2 rounded-lg shadow border transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="text-sm font-semibold">Kembali</span>
        </a>
    </div>

    <div class="max-w-4xl mx-auto bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden">
        <div class="bg-gray-800 p-8 text-white flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">NOTA PENYESUAIAN STOK</h1>
                <p class="text-gray-400 text-sm mt-1 uppercase tracking-widest">Stock Adjustment Note</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-400">Nomor Referensi</p>
                <p class="text-xl font-mono font-bold">{{ $movement->reference_number }}</p>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-3 gap-8 pb-8 border-b border-gray-100">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase">Tanggal</label>
                    <p class="text-gray-700 font-medium">{{ $movement->created_at->format('d F Y') }}</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase">Gudang / Lokasi</label>
                    <p class="text-gray-700 font-medium">Pulutan, Semenrejo</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase">Petugas</label>
                    <p class="text-gray-700 font-medium">{{ $movement->user->name }}</p>
                </div>
            </div>

            <div class="mt-8">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-xs font-bold text-gray-500 uppercase tracking-wider border-b">
                            <th class="py-3 px-2">Produk</th>
                            <th class="py-3 px-2 text-center">Stok Sistem</th>
                            <th class="py-3 px-2 text-center">Fisik/Baru</th>
                            <th class="py-3 px-2 text-center">Selisih</th>
                            <th class="py-3 px-2">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="py-4 px-2">
                                <span class="font-bold text-gray-800">{{ $movement->product->name }}</span>
                                <p class="text-xs text-gray-500">{{ $movement->product->sku }}</p>
                            </td>
                            <td class="py-4 px-2 text-center text-gray-600">{{ $movement->adjustment->stock_before }}</td>
                            <td class="py-4 px-2 text-center text-gray-800 font-semibold">{{ $movement->adjustment->stock_after }}</td>
                            <td class="py-4 px-2 text-center">
                                @php $diff = $movement->adjustment->difference @endphp
                                <span class="{{ $diff >= 0 ? 'text-green-600' : 'text-red-600' }} font-bold text-sm">
                                    {{ $diff > 0 ? '+' : '' }}{{ $diff }}
                                </span>
                            </td>
                            <td class="py-4 px-2 text-sm text-gray-500 italic">
                                {{ $movement->adjustment->note ?? '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-16 grid grid-cols-2 gap-12 text-center">
                <div>
                    <p class="text-gray-400 text-xs uppercase font-bold mb-12">Dibuat Oleh,</p>
                    <div class="border-b border-gray-300 w-48 mx-auto"></div>
                    <p class="text-gray-700 text-sm mt-2 font-medium">{{ $movement->user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs uppercase font-bold mb-12">Disetujui Oleh,</p>
                    <div class="border-b border-gray-300 w-48 mx-auto"></div>
                    <p class="text-gray-700 text-sm mt-2 font-medium">Kepala Gudang</p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto mt-6 flex justify-end gap-3 no-print">
        <button onclick="window.print()" class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow-lg transition font-bold">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Cetak Nota Adjustment
        </button>
    </div>

</body>
</html>