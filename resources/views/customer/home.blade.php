@extends('layouts.customer')

@section('content')
<h1 class="text-2xl md:text-3xl font-black mb-8 text-gray-800 tracking-tight">
    Menu Unggulan
</h1>

<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
@foreach ($products as $product)
@php
    $currentQty = session("cart.$product->id", 0);
@endphp

<div
    x-data="{
        count: {{ $currentQty }},
        stock: {{ $product->stock }},
        updateServer(newCount) {
            if (newCount < 0) return;

            if (newCount > this.stock) {
                alert('Stok tidak mencukupi');
                return;
            }

            const oldCount = this.count;
            this.count = newCount;

            fetch('{{ route('cart.update') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    product_id: {{ $product->id }},
                    quantity: this.count
                })
            })
            .then(res => res.json())
            .then(data => {
                window.dispatchEvent(new CustomEvent('cart-updated', {
                    detail: {
                        total: data.totalQty,
                        fullCart: data.cart
                    }
                }));
            })
            .catch(() => {
                this.count = oldCount;
                alert('Gagal update cart');
            });
        }
    }"
    class="bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col h-full overflow-hidden transition-all hover:border-orange-200"
>

    <!-- IMAGE -->
    <div class="relative h-32 md:h-44 bg-gray-50 overflow-hidden">
        @if ($product->image)
            <img
                src="{{ asset('storage/' . $product->image) }}"
                alt="{{ $product->name }}"
                class="w-full h-full object-cover"
            >
        @else
            <div class="w-full h-full flex items-center justify-center bg-orange-50 text-orange-200">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        @endif

        <div class="absolute top-2 left-2">
            <span class="bg-white/90 backdrop-blur-sm text-[9px] font-bold px-2 py-0.5 rounded-full text-gray-600 shadow-sm border border-gray-100">
                Stok: {{ $product->stock }}
            </span>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="p-3 md:p-5 flex flex-col flex-grow">
        <div class="flex-grow">
            <h3 class="font-bold text-sm md:text-lg text-gray-800 leading-tight mb-1 line-clamp-1">
                {{ $product->name }}
            </h3>
            <p class="text-gray-400 text-[10px] md:text-xs mb-3 line-clamp-2 leading-relaxed">
                {{ $product->description }}
            </p>
        </div>

        <div class="flex flex-col gap-3">
            <span class="text-orange-600 font-extrabold text-sm md:text-xl leading-none">
                Rp {{ number_format($product->price_sell, 0, ',', '.') }}
            </span>

            <div class="relative min-h-[36px] md:min-h-[44px]">

                <!-- BUTTON TAMBAH -->
                <button
                    x-show="count === 0"
                    @click="updateServer(1)"
                    class="w-full h-8 md:h-11 bg-orange-600 text-white rounded-lg md:rounded-xl text-[10px] md:text-sm font-bold hover:bg-orange-700 active:scale-95 transition-all flex items-center justify-center gap-1"
                >
                    <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah
                </button>

                <!-- COUNTER -->
                <div
                    x-show="count > 0"
                    x-transition:enter="transition ease-out duration-200"
                    class="flex items-center justify-between bg-orange-50 rounded-lg md:rounded-xl p-0.5 md:p-1 border border-orange-100 h-8 md:h-11"
                >
                    <button
                        @click="updateServer(count - 1)"
                        class="w-7 h-7 md:w-9 md:h-9 flex items-center justify-center bg-white text-orange-600 rounded-md md:rounded-lg shadow-sm active:scale-90 transition-all font-bold"
                    >
                        -
                    </button>

                    <span
                        x-text="count"
                        class="text-xs md:text-base font-black text-orange-700"
                    ></span>

                    <button
                        @click="updateServer(count + 1)"
                        :disabled="count >= stock"
                        :class="count >= stock ? 'bg-gray-200 text-gray-400' : 'bg-orange-600 text-white shadow-sm'"
                        class="w-7 h-7 md:w-9 md:h-9 flex items-center justify-center rounded-md md:rounded-lg font-bold active:scale-90 transition-all"
                    >
                        +
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>
@endforeach
</div>
@endsection
