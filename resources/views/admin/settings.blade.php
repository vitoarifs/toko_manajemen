<x-app-layout>
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-900 tracking-tight">
                Settings
            </h2>
            <div class="flex align-middle gap-3">
                <a href="{{ route('shops.index') }}"
                class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all duration-200 ease-in-out rounded-lg shadow-sm border border-blue-700 relative z-10">
                Profil Toko
                </a>
                <a href="{{ route('settings.create') }}"
                class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all duration-200 ease-in-out rounded-lg shadow-sm border border-blue-700 relative z-10">
                Tambah Produk
                </a>
            </div>
        </div>
    </header>

    <div class="py-12 mb-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-white">
                @foreach ($products as $item)
                <div class="bg-neutral-primary-soft bg-blue-700 block max-w-sm p-6 border border-default rounded-base shadow-xs rounded">
                    <a href="#">
                        <img class="rounded-base" src="/docs/images/blog/image-1.jpg" alt="" />
                    </a>
                    <div class="flex justify-between">
                        <a href="#">
                            <h5 class="mt-6 mb-2 text-2xl font-semibold tracking-tight text-heading">{{ $item->name }}</h5>
                        </a>
                        <a href="{{ route('stock.adjustment.create', $item->id) }}" class="inline-block px-6 py-3 bg-blue-600 text-white font-medium text-md leading-tight rounded shadow-md hover:bg-blue-800 hover:shadow-lg focus:bg-blue-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-blue-800 active:shadow-lg transition duration-150 ease-in-out">
                        Sesuaikan
                        </a>
                    </div>
                    <p class="text-body">Stok: {{ $item->stock }} {{ $item->unit }}</p>
                    <p class="mb-6 text-body">Harga: Rp.{{ number_format($item->price_sell, 0, ',', '.') }}/{{ $item->unit }}</p>
                    <div class="flex flex-row justify-between">
                        <a href="{{ route('settings.edit', $item->id) }}" class="inline-flex items-center text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                            Edit
                            <svg class="w-4 h-4 ms-1.5 rtl:rotate-180 -me-0.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4"/></svg>
                        </a>
                        <div class="flex align-center gap-2">
                            <a href="{{ route('stock.purchases.create', $item->id) }}" class="bg-slate-900 inline-flex items-center text-body bg-neutral-secondary-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none rounded">
                                Tambah stok
                            </a>

                        @if ($item->is_active)
                            <form action="{{ route('settings.destroy', $item->id) }}"
                                method="POST"
                                onsubmit="return confirm('Nonaktifkan produk ini?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="text-white bg-red-600 hover:bg-red-700
                                        focus:ring-4 focus:ring-red-300
                                        font-medium rounded text-sm px-4 py-2.5">
                                    Nonaktifkan
                                </button>
                            </form>
                        @else
                            <form action="{{ route('settings.activate', $item->id) }}"
                                method="POST">
                                @csrf

                                <button type="submit"
                                    class="text-white bg-green-600 hover:bg-green-700
                                        focus:ring-4 focus:ring-green-300
                                        font-medium rounded text-sm px-4 py-2.5">
                                    Aktifkan
                                </button>
                            </form>
                        @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="fixed bottom-0 right-0 left-0 items-center justify-between border-t-2 px-4 py-3 sm:px-6 bg-white">
            <div class="flex flex-1 justify-between sm:hidden">
                @if ($products->onFirstPage())
                    <span class="relative inline-flex items-center rounded-md border border-gray-700 px-4 py-2 text-sm font-medium text-gray-500 cursor-not-allowed">
                        Previous
                    </span>
                @else
                    <a href="{{ $products->previousPageUrl() }}" class="relative inline-flex items-center rounded-md border border-white bg-white px-4 py-2 text-sm font-medium text-blue-600 hover:bg-gray-100">
                        Previous
                    </a>
                @endif

                @if ($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}" class="relative ml-3 inline-flex items-center rounded-md border border-white bg-white px-4 py-2 text-sm font-medium text-blue-600 hover:bg-gray-100">
                        Next
                    </a>
                @else
                    <span class="relative ml-3 inline-flex items-center rounded-md border border-gray-700 px-4 py-2 text-sm font-medium text-gray-500 cursor-not-allowed">
                        Next
                    </span>
                @endif
            </div>
            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm">
                        <span class="font-medium">Jumlah produk: {{ $products->total() }}</span>
                    </p>
                </div>
                <div>
                <nav aria-label="Pagination" class="text-white isolate inline-flex -space-x-px rounded-md">
                    {{ $products->links() }}
                </nav>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
