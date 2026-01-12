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
<body class="font-sans antialiased bg-gray-50">
    <div class="flex items-center justify-center min-h-screen p-4 sm:p-6">
        <form action="{{ route('settings.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="w-full max-w-2xl bg-white p-6 sm:p-10 rounded-2xl shadow-xl border border-slate-100">
            @csrf
            @method('PUT')

            <div class="mb-8">
                <a href="javascript:history.back()" class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800 transition-colors mb-4 group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Daftar Produk
                </a>
                
                <h2 class="text-2xl font-extrabold text-slate-800">Edit Produk</h2>
                <p class="text-sm text-slate-500">Perbarui detail informasi produk di bawah ini.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="md:col-span-2 space-y-1.5">
                    <label class="text-sm font-semibold text-slate-700 ml-1">Nama Produk</label>
                    <input value="{{ old('name', $product->name) }}" type="text" name="name" class="input-modern" placeholder="Contoh: Indomie" required />
                </div>

                <div class="md:col-span-2 space-y-1.5">
                    <label class="text-sm font-semibold text-slate-700 ml-1">Kategori</label>
                    <select name="category_id" class="input-modern" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>


                <div class="space-y-1.5">
                    <label class="text-sm font-semibold text-slate-700 ml-1">SKU / Kode</label>
                    <input value="{{ old('sku', $product->sku) }}" type="text" name="sku" class="input-modern" placeholder="Contoh: KODE-001" required />
                </div>

                <div class="space-y-1.5">
                    <label class="text-sm font-semibold text-slate-700 ml-1">Satuan & Stok</label>
                    <div class="flex shadow-sm rounded-xl overflow-hidden border border-slate-200 focus-within:ring-4 focus-within:ring-indigo-500/10 focus-within:border-indigo-500 transition-all duration-200">
                        <select name="unit" class="bg-slate-50 border-r border-slate-200 text-slate-700 text-sm px-3 py-2.5 outline-none hover:bg-slate-100 transition-colors w-1/3 cursor-pointer">
                            <option value="pcs" {{ old('unit', $product->unit) == 'pcs' ? 'selected' : '' }}>pcs</option>
                            <option value="botol" {{ old('unit', $product->unit) == 'botol' ? 'selected' : '' }}>botol</option>
                            <option value="cup" {{ old('unit', $product->unit) == 'cup' ? 'selected' : '' }}>cup</option>
                            <option value="porsi" {{ old('unit', $product->unit) == 'porsi' ? 'selected' : '' }}>porsi</option>
                            <option value="pack" {{ old('unit', $product->unit) == 'pack' ? 'selected' : '' }}>pack</option>
                            <option value="box" {{ old('unit', $product->unit) == 'box' ? 'selected' : '' }}>box</option>
                            <option value="kg" {{ old('unit', $product->unit) == 'kg' ? 'selected' : '' }}>kg</option>
                            <option value="gram" {{ old('unit', $product->unit) == 'gram' ? 'selected' : '' }}>gram</option>
                            <option value="liter" {{ old('unit', $product->unit) == 'liter' ? 'selected' : '' }}>liter</option>
                            <option value="ml" {{ old('unit', $product->unit) == 'ml' ? 'selected' : '' }}>ml</option>
                        </select>
                        
                        <div class="relative flex-1">
                            <input 
                                type="number" 
                                name="stock" 
                                min="0"
                                value="{{ old('stock', $product->stock) }}"
                                class="w-full bg-white text-slate-700 text-sm px-4 py-2.5 outline-none placeholder:text-slate-400" 
                                placeholder="0" 
                            />
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span class="text-slate-400 text-[10px] font-bold">QTY</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-sm font-semibold text-slate-700 ml-1">Harga Beli (satuan)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm">Rp</span>
                        <input value="{{ old('price_buy', $product->price_buy) }}" type="number" name="price_buy" class="input-modern pl-11" placeholder="0" />
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-sm font-semibold text-slate-700 ml-1">Harga Jual (satuan)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm">Rp</span>
                        <input type="number" value="{{ old('price_sell', $product->price_sell) }}" name="price_sell" class="input-modern pl-11" placeholder="0" />
                    </div>
                </div>

                <div class="md:col-span-2 space-y-1.5">
                    <label class="text-sm font-semibold text-slate-700 ml-1">Deskripsi Produk</label>
                    <textarea name="description" rows="3" class="input-modern py-3" placeholder="Jelaskan detail produk...">
                        {{ old('description', $product->description) }}
                    </textarea>
                </div>

                <div class="md:col-span-2 space-y-1.5">
                    <label class="text-sm font-semibold text-slate-700 ml-1">Foto Produk</label>
                    <input type="file" name="image" class="input-modern file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer pt-2" />
                </div>
            </div>

            <div class="pt-8">
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl transition-all duration-300 shadow-lg shadow-indigo-200 active:scale-[0.98]">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>

    <style>
        /* Menggabungkan focus & hover ke dalam base class agar kode HTML lebih bersih */
        .input-modern {
            @apply w-full bg-white placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded-xl px-4 py-2.5 transition-all duration-200 outline-none hover:border-indigo-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 shadow-sm;
        }
    </style>
</body>
</html>