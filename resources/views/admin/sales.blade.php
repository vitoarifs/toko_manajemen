<x-app-layout>
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-900 tracking-tight">
                History Pembayaran
            </h2>
        </div>
    </header>



<div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
            <tr>
                <th scope="col" class="px-6 py-3 font-medium">
                    No
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Tanggal
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Produk
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Oleh
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Qty
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Tipe Pembayaran
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Status Pembayaran
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Total
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sales as $sales)
                <tr class="bg-neutral-primary border-b border-default">
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{ $loop->iteration }}
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{ $sales->created_at->translatedFormat('d F Y H:i') }}

                    </th>
                    <td class="px-6 py-4">
                        {{ $sales->product->name }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $sales->order->customer_name }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $sales->qty }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $sales->order->payment_method }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $sales->order->payment_status }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $sales->subtotal }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

</x-app-layout>
