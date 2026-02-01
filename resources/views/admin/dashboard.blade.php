<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="flex justify-center items-center bg-slate-100 p-4">
            
            <div class="grid grid-cols-2 grid-rows-2 gap-5 w-full max-w-4xl">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-blue-600 p-5 border border-white/10 rounded-xl shadow-sm hover:bg-blue-700 transition-all">
                        <p class="text-blue-100 text-sm font-medium mb-1">Total Modal</p>
                        <h5 class="text-2xl font-bold text-white tracking-tight">
                            Rp {{ number_format($totalCapital, 0, ',', '.') }}
                        </h5>
                    </div>

                    <div class="bg-blue-600 p-5 border border-white/10 rounded-xl shadow-sm hover:bg-blue-700 transition-all">
                        <p class="text-blue-100 text-sm font-medium mb-1">Total Produk</p>
                        <h5 class="text-2xl font-bold text-white tracking-tight">
                            {{ $totalProduct }} <span class="text-sm font-normal opacity-80">Item</span>
                        </h5>
                    </div>

                    @php
                        $profit = $totalPriceSell - $totalCapital;
                    @endphp

                    <div class="bg-emerald-600 p-5 border border-white/10 rounded-xl shadow-sm hover:bg-emerald-700 transition-all">
                        <p class="text-emerald-100 text-sm font-medium mb-1">Potensi Keuntungan</p>
                        <h5 class="text-2xl font-bold text-white tracking-tight">
                            Rp {{ number_format($profit, 0, ',', '.') }}
                        </h5>
                    </div>
                </div>

                <div class="bg-blue-600 p-6 border border-gray-200 rounded-lg shadow-sm">
                    <p class="text-white font-bold mb-4 border-b border-blue-400 pb-2 text-lg">Jumlah Per Kategori</p>
                    
                    <ul class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach ($totalCategory as $cat)
                            <li class="text-white">
                                <span class="block text-sm opacity-80 uppercase tracking-wide">{{ $cat->name }}</span>
                                <span class="text-2xl font-bold">{{ $cat->products_count }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
