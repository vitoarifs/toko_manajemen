<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Overview') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="flex justify-center items-center bg-slate-100 p-4">
            

            <h1>Jangan lupa ganti kode ini setelah halaman pelanggan selesai dibuat</h1>
            <div class="grid grid-cols-2 grid-rows-2 gap-5 w-full max-w-4xl">

                {{-- Halaman ini akan jadi pemantauan keseluruhan toko --}}
                {{-- Jangan lupa ganti kode ini setelah halaman pelanggan selesai dibuat --}}
                
                <div class="bg-blue-600 p-6 border border-gray-200 rounded-lg shadow-sm hover:bg-blue-700 transition-colors">
                    <h5 class="mb-3 text-2xl font-semibold tracking-tight text-white leading-8">Rp {{ number_format($totalPriceSell, 0, ',', '.') }}</h5>
                    <p class="text-white opacity-90">Total Penjualan</p>
                </div>

                <div class="bg-blue-600 p-6 border border-gray-200 rounded-lg shadow-sm hover:bg-blue-700 transition-colors">
                    <ul>
                    @foreach ($lowStockProducts as $item)
                        <li class="mb-3 text-2xl font-semibold tracking-tight text-white leading-8">{{ $item->name }} ({{ $item->stock }})</li>
                    @endforeach
                    </ul>
                    <p class="text-white opacity-90">Stok Hampir Habis</p>
                </div>

                <div class="bg-blue-600 p-6 border border-gray-200 rounded-lg shadow-sm hover:bg-blue-700 transition-colors">
                    <h5 class="mb-3 text-2xl font-semibold tracking-tight text-white leading-8">{{ $totalProduct }}</h5>
                    <p class="text-white opacity-90">Jumlah Produk</p>
                </div>

                <div class="bg-blue-600 p-6 border border-gray-200 rounded-lg shadow-sm hover:bg-blue-700 transition-colors">
                    <h5 class="mb-3 text-2xl font-semibold tracking-tight text-white leading-8">Rp {{ number_format($totalCapital, 0, ',', '.') }}</h5>
                    <p class="text-white opacity-90">Total Modal</p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
