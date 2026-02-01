@extends('layouts.customer')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-16">

    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">

        {{-- HEADER --}}
        <div class="bg-indigo-600 text-white p-8 text-center">
            <div class="mx-auto w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mb-4">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h1 class="text-3xl font-extrabold tracking-wide">
                Pesanan Berhasil 🎉
            </h1>
            <p class="text-indigo-100 mt-2 text-sm">
                Terima kasih, pesanan kamu sudah diterima oleh sistem
            </p>
        </div>

        {{-- BODY --}}
        <div class="p-8 space-y-6">

            <div class="grid grid-cols-2 gap-6 text-sm">
                <div class="bg-gray-50 p-4 rounded-xl">
                    <p class="text-gray-500 mb-1">Nomor Invoice</p>
                    <p class="font-extrabold text-lg text-indigo-600">
                        {{ $order->invoice_number }}
                    </p>
                </div>

                <div class="bg-gray-50 p-4 rounded-xl">
                    <p class="text-gray-500 mb-1">Nomor Meja</p>
                    <p class="font-extrabold text-lg">
                        {{ $order->table_number ?? '-' }}
                    </p>
                </div>

                <div class="bg-gray-50 p-4 rounded-xl">
                    <p class="text-gray-500 mb-1">Metode Pembayaran</p>
                    <p class="font-bold capitalize">
                        {{ $order->payment_method }}
                    </p>
                </div>

                <div class="bg-gray-50 p-4 rounded-xl">
                    <p class="text-gray-500 mb-1">Status Pembayaran</p>

                    @if ($order->payment_status === 'paid')
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                            SUDAH DIBAYAR
                        </span>
                    @else
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">
                            MENUNGGU PEMBAYARAN
                        </span>
                    @endif
                </div>
            </div>

            <div class="border-t pt-6">
                <div class="flex justify-between items-center text-lg font-bold">
                    <span>Total Pembayaran</span>
                    <span class="text-indigo-600 text-2xl">
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            @if ($order->payment_method === 'transfer')
                <div class="bg-indigo-50 border border-indigo-200 rounded-2xl p-6 text-center">
                    <h3 class="font-extrabold text-indigo-700 mb-2">
                        Silakan Scan QRIS
                    </h3>

                    <img src="{{ asset('images/qris-example.png') }}"
                         class="mx-auto w-56 my-4 rounded-xl shadow">

                    <p class="text-xs text-indigo-600">
                        Setelah transfer, silakan konfirmasi ke kasir
                    </p>
                </div>
            @endif

            <div class="grid sm:grid-cols-2 gap-4 pt-4">

                <a href="{{ route('home') }}"
                   class="w-full text-center py-3 rounded-xl border border-gray-300 font-bold text-gray-700 hover:bg-gray-100 transition">
                    Pesan Lagi
                </a>

                <a href=""
                   class="w-full text-center py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition shadow-lg">
                    Lihat Status Pesanan
                </a>
            </div>

            <p class="text-[11px] text-gray-400 text-center pt-4 uppercase tracking-widest font-semibold">
                Pesanan akan otomatis masuk ke dapur
            </p>

        </div>
    </div>
</div>
@endsection
