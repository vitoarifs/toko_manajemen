@extends('layouts.customer')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-8">
        <div class="bg-indigo-600 text-white p-2 rounded-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
        </div>
        <h1 class="text-3xl font-extrabold text-gray-900">Konfirmasi Pesanan</h1>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" class="grid lg:grid-cols-3 gap-8">
        @csrf

        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold mb-5 text-gray-800 flex items-center gap-2">
                    <span class="w-1.5 h-5 bg-indigo-600 rounded-full"></span>
                    Informasi Pelanggan
                </h2>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                        <input name="customer_name" type="text" placeholder="Contoh: Budi Santoso"
                            class="w-full border-gray-200 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition border">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Nomor WhatsApp/HP</label>
                        <input name="phone" type="tel" placeholder="0812xxxx"
                            class="w-full border-gray-200 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition border">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-semibold mb-1 text-red-500">Nomor Meja</label>
                    <input name="table_number" type="number" placeholder="Contoh: 05"
                        class="w-full border-gray-200 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition border font-bold text-lg">
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Catatan Pesanan (Opsional)</label>
                    <textarea name="notes" rows="2"
                        class="w-full border-gray-200 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition border"
                        placeholder="Contoh: Tidak pakai pedas, es dipisah..."></textarea>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold mb-5 text-gray-800 flex items-center gap-2">
                    <span class="w-1.5 h-5 bg-indigo-600 rounded-full"></span>
                    Metode Pembayaran
                </h2>

                <div class="grid grid-cols-2 gap-4">
                    <label class="relative flex items-center p-4 border rounded-xl cursor-pointer hover:bg-indigo-50 transition group">
                        <input type="radio" name="payment_method" value="cash" class="w-4 h-4 text-indigo-600" checked>
                        <div class="ml-3">
                            <span class="block font-bold text-gray-800">Tunai / Kasir</span>
                            <span class="block text-xs text-gray-500">Bayar langsung di kasir</span>
                        </div>
                    </label>

                    <label class="relative flex items-center p-4 border rounded-xl cursor-pointer hover:bg-indigo-50 transition group">
                        <input type="radio" name="payment_method" value="transfer" class="w-4 h-4 text-indigo-600">
                        <div class="ml-3">
                            <span class="block font-bold text-gray-800">QRIS / Transfer</span>
                            <span class="block text-xs text-gray-500">Scan kode QR di meja</span>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-2xl shadow-lg border border-indigo-50 sticky top-24">
                <h2 class="text-lg font-bold mb-6 text-gray-800">Ringkasan Pesanan</h2>

                <div class="max-h-64 overflow-y-auto pr-2 mb-4 space-y-4">
                    @foreach ($cartItems as $item)
                        <div class="flex justify-between items-start gap-4">
                            <div class="flex-1">
                                <h4 class="text-sm font-bold text-gray-800 line-clamp-1">{{ $item->product->name }}</h4>
                                <p class="text-xs text-gray-400 font-medium italic">{{ $item->qty }}x @ Rp {{ number_format($item->product->price_sell, 0, ',', '.') }}</p>
                            </div>
                            <span class="text-sm font-semibold text-gray-700 whitespace-nowrap">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-dashed pt-4 space-y-2">
                    <div class="flex justify-between text-gray-500 text-sm">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold text-green-600 uppercase tracking-tighter">
                        <span>Pajak Resto (0%)</span>
                        <span>Rp 0</span>
                    </div>
                    <div class="flex justify-between pt-2 text-xl font-black text-gray-900 border-t mt-2">
                        <span>Total</span>
                        <span class="text-indigo-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button type="submit"
                    class="mt-8 w-full bg-indigo-600 text-white py-4 rounded-xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-1 transition-all active:scale-95 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Pesan Sekarang
                </button>
                
                <p class="text-[10px] text-gray-400 text-center mt-4 uppercase tracking-widest font-semibold">Pesanan akan langsung dikirim ke dapur</p>
            </div>
        </div>
    </form>
</div>
@endsection