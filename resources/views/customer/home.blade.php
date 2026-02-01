@extends('layouts.customer')
@section('content')
<h1 class="text-3xl font-bold mb-8 text-gray-800">Featured Products</h1>

<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach ($products as $product)
    <div x-data="{
    count: 0,
    stock: {{ $product->stock }},

    updateServer(newCount) {

        if (newCount < 0) return;

        if (newCount > this.stock) {
            alert('Stok tidak mencukupi');
            return;
        }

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
        });
    }
}" class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition border border-gray-100">
        
        <div class="h-48 bg-gray-100 flex items-center justify-center overflow-hidden relative group">
            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                    alt="{{ $product->name }}"
                    class="w-full h-full object-cover object-center
                            group-hover:scale-110 transition-transform duration-500">
            @else
                <div class="flex flex-col items-center text-gray-400">
                    <svg class="w-12 h-12 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-[10px] font-medium uppercase tracking-widest">No Image</span>
                </div>
            @endif
        </div>

        <div class="p-5">
            <h3 class="font-semibold text-lg text-gray-800">{{ $product->name }}</h3>
            <p class="text-gray-500 text-sm mb-4 line-clamp-2 italic">{{ $product->description }}</p>
            <p class="text-indigo-600 text-sm mb-4 line-clamp-2 italic">Stock: {{ $product->stock }} {{ $product->unit }}</p>

            <div class="flex justify-between items-center mb-2">
                <span class="text-indigo-600 font-bold text-lg">Rp {{ number_format($product->price_sell, 0, ',', '.') }}</span>
            </div>

            <div class="mt-4">
                <button x-show="count === 0" @click="updateServer(1)" class="w-full bg-indigo-600 text-white px-4 py-2.5 rounded-lg text-sm font-semibold hover:bg-indigo-700 transition flex items-center justify-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Add to Cart</button>

                <div x-show="count > 0" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95"
                    class="flex items-center justify-between bg-indigo-50 rounded-xl p-1 border border-indigo-100 shadow-sm">
                    
                    <button @click="updateServer(count - 1)" 
                            class="w-10 h-10 flex items-center justify-center bg-white text-indigo-600 rounded-lg shadow-sm hover:bg-red-50 hover:text-red-600 transition-colors focus:outline-none font-bold text-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4" />
                        </svg>
                    </button>
                    
                    <div class="flex flex-col items-center leading-none">
                        <span x-text="count" class="text-lg font-bold text-indigo-700"></span>
                        <span class="text-[10px] uppercase text-indigo-400 font-semibold tracking-wider">Qty</span>
                    </div>
                    
                    <button @click="updateServer(count + 1)"
                        :disabled="count >= stock"
                        :class="count >= stock 
                            ? 'bg-gray-300 cursor-not-allowed' 
                            : 'bg-indigo-600 hover:bg-indigo-700'" 
                            class="w-10 h-10 flex items-center justify-center bg-indigo-600 text-white rounded-lg shadow-sm hover:bg-indigo-700 transition-colors focus:outline-none font-bold text-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection