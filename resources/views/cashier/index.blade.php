<x-app-layout>
    <div class="max-w-[1600px] mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Daftar Antrean Pesanan</h2>
                <p class="text-sm text-gray-500">Kelola pesanan pelanggan yang masuk hari ini</p>
            </div>
            <div class="flex items-center space-x-2 bg-blue-50 border border-blue-100 px-4 py-2 rounded-lg">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span>
                </span>
                <span class="text-blue-800 text-sm font-bold">
                    {{ $orders->count() }} Pesanan Aktif
                </span>
            </div>
        </div>

        <div id="order-container"
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($orders as $order)
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col overflow-hidden">
                    <div class="p-4 border-b border-gray-100 bg-white">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400 bg-gray-50 px-2 py-0.5 rounded">#{{ $order->id }}</span>
                            <span class="text-xs font-medium text-gray-500 flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $order->created_at->format('H:i') }}
                            </span>
                        </div>
                        <h3 class="text-lg font-extrabold text-gray-900 truncate">{{ $order->order_code }}</h3>
                        <div class="flex items-center text-sm text-gray-600 mt-1">
                            <div class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center mr-2 text-[10px] font-bold shadow-sm">
                                {{ strtoupper(substr($order->customer_name ?? 'G', 0, 1)) }}
                            </div>
                            <span class="truncate font-semibold">{{ $order->customer_name ?? 'Guest' }}</span>
                        </div>
                    </div>

                    <div class="p-4 flex-grow flex flex-col gap-4 bg-white">
                        <ul class="space-y-2">
                            @foreach ($order->items as $item)
                                <li class="flex justify-between items-start text-sm">
                                    <span class="text-gray-700 leading-tight font-medium">
                                        <span class="font-bold text-gray-900 mr-1">{{ $item->qty }}x</span> {{ $item->product->name }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>

                        @if($order->notes)
                        <div class="mt-auto pt-3 border-t border-dashed border-gray-200">
                            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-2.5 rounded">
                                <div class="flex items-center mb-1">
                                    <svg class="w-3.5 h-3.5 text-yellow-600 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"></path><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"></path></svg>
                                    <span class="text-[10px] font-bold uppercase text-yellow-700 tracking-wider">Catatan Dapur</span>
                                </div>
                                <p class="text-sm italic text-yellow-800 leading-snug">
                                    "{{ $order->notes }}"
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="p-4 bg-gray-50 border-t border-gray-100">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Tagihan</span>
                            <span class="text-lg font-black text-green-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex flex-col gap-2">
                            <form action="{{ route('kasir.pay', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2.5 rounded-lg font-bold text-sm transition-all transform active:scale-[0.98] shadow-sm">
                                    Terima Pembayaran
                                </button>
                            </form>

                            <form action="{{ route('kasir.delete', $order->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full text-red-400 hover:text-red-600 py-1 text-xs font-bold transition-colors">
                                    Batalkan Pesanan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center py-32 bg-white border-2 border-dashed border-gray-200 rounded-3xl text-center">
                    <div class="bg-orange-50 w-28 h-28 rounded-full flex items-center justify-center mb-6 shadow-inner">
                        <svg class="w-14 h-14 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 2v20m0-20c-4.418 0-8 3.582-8 8v4h16v-4c0-4.418-3.582-8-8-8zM4 14l-2 3v2a2 2 0 002 2h16a2 2 0 002-2v-2l-2-3"></path>
                             <circle cx="12" cy="13" r="1" fill="currentColor"></circle>
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18c3.314 0 6-2.686 6-6S15.314 6 12 6s-6 2.686-6 6 2.686 6 6 6z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900">Belum Ada Pesanan</h3>
                    <p class="text-gray-500 mt-2 max-w-sm mx-auto">Dapur sedang santai. Semua pesanan baru akan muncul secara real-time di sini.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>