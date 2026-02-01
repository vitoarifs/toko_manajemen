@extends('layouts.customer')
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-3xl font-extrabold mb-8 text-gray-900 flex items-center gap-3">
            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            Your Shopping Cart
        </h2>
        
        @php 
            $cart = session('cart', []); 
            $grandTotal = 0;
        @endphp

        @if(count($cart) > 0)
            <div class="divide-y divide-gray-100">
                @foreach($cart as $id => $quantity)
                    @php 
                        $product = \App\Models\Product::find($id); 
                        $itemTotal = $product->price_sell * $quantity;
                        $grandTotal += $itemTotal;
                    @endphp
                    <div class="flex items-center justify-between py-6 group">
                        <div class="flex items-center gap-6">
                            <div class="w-20 h-20 bg-gray-50 rounded-xl border border-gray-100 flex items-center justify-center text-gray-400 group-hover:bg-indigo-50 transition-all duration-300 overflow-hidden">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                        alt="{{ $product->name }}"
                                        class="w-full h-full object-cover object-center transform group-hover:scale-110 transition-transform duration-500 ease-in-out">
                                @else
                                    <svg class="w-8 h-8 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-gray-800">{{ $product->name }}</h4>
                                <p class="text-indigo-600 font-medium">
                                    Rp {{ number_format($product->price_sell, 0, ',', '.') }} x {{ $quantity }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-400 uppercase tracking-wider font-semibold">Subtotal</p>
                            <p class="font-bold text-xl text-gray-900">Rp {{ number_format($itemTotal, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-10 pt-6 border-t-2 border-dashed border-gray-100">
                <div class="flex flex-col items-end gap-2">
                    <div class="flex justify-between w-full md:w-80 text-gray-500">
                        <span>Total Items:</span>
                        <span class="font-semibold text-gray-800">{{ count($cart) }} Produk</span>
                    </div>
                    <div class="flex justify-between w-full md:w-80 text-2xl font-black text-gray-900 pt-2">
                        <span>Grand Total:</span>
                        <span class="text-indigo-600">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="mt-10 flex flex-col md:flex-row justify-between items-center gap-4">
                    <a href="{{ route('home') }}" class="text-gray-500 font-semibold hover:text-gray-700 flex items-center gap-2 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Lanjut Belanja
                    </a>
                    <a href="{{ route('checkout') }}" class="w-full md:w-auto bg-indigo-600 text-white px-10 py-4 rounded-2xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-1 transition-all flex items-center justify-center gap-3">
                        Lanjut ke Checkout
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        @else
            <div class="text-center py-20">
                <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-300">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <p class="text-gray-500 text-lg">Keranjang masih kosong. Yuk belanja!</p>
                <a href="{{ route('home') }}" class="mt-6 inline-block bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition">Lihat Produk</a>
            </div>
        @endif
    </div>
</div>
@endsection