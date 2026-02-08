@extends('layouts.customer')

@section('content')
@php $grandTotal = 0; @endphp

<div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow">
    <h2 class="text-3xl font-black mb-6">Shopping Cart</h2>

    @if(count($cart))
        @foreach($cart as $id => $qty)
            @php
                $product = $products[$id];
                $subtotal = $product->price_sell * $qty;
                $grandTotal += $subtotal;
            @endphp

            <div class="flex justify-between border-b py-4">
                <div>
                    <h4 class="font-bold">{{ $product->name }}</h4>
                    <p class="text-orange-600">
                        Rp {{ number_format($product->price_sell,0,',','.') }} × {{ $qty }}
                    </p>
                </div>
                <div class="font-bold">
                    Rp {{ number_format($subtotal,0,',','.') }}
                </div>
            </div>
        @endforeach

        <div class="text-right mt-6 text-2xl font-black">
            Total: Rp {{ number_format($grandTotal,0,',','.') }}
        </div>

        <div class="mt-6 flex justify-between">
            <a href="{{ route('home') }}" class="text-gray-500">← Lanjut Belanja</a>
            <a href="{{ route('checkout') }}" class="bg-orange-600 text-white px-6 py-3 rounded font-bold">
                Checkout
            </a>
        </div>
    @else
        <p class="text-center text-gray-500">Cart kosong</p>
    @endif
</div>
@endsection
