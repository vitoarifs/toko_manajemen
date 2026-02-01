@extends('layouts.customer')
@section('content')
<div class="max-w-3xl mx-auto bg-white border rounded-lg shadow-sm overflow-hidden">
    <div class="bg-indigo-600 p-8 text-white flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold">INVOICE</h1>
            <p class="opacity-80">#INV-2024001</p>
        </div>
        <div class="text-right text-sm">
            <p class="font-bold">Date Paid:</p>
            <p>October 24, 2024</p>
        </div>
    </div>
    
    <div class="p-8">
        <div class="flex justify-between mb-8">
            <div>
                <h4 class="text-gray-400 uppercase text-xs font-bold tracking-wider mb-2">Billed To:</h4>
                <p class="font-bold">John Doe</p>
                <p class="text-gray-500 text-sm w-48">Jl. Mawar No. 123, Jakarta Selatan, DKI Jakarta</p>
            </div>
        </div>

        <table class="w-full text-left mb-8">
            <thead>
                <tr class="text-gray-400 text-sm uppercase tracking-wide border-b">
                    <th class="py-3 font-medium">Description</th>
                    <th class="py-3 font-medium text-right">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y text-gray-700">
                <tr>
                    <td class="py-4 font-medium">Wireless Headphones</td>
                    <td class="py-4 text-right">Rp 500.000</td>
                </tr>
            </tbody>
        </table>

        <div class="flex justify-end">
            <div class="w-full md:w-1/3 space-y-2 border-t pt-4">
                <div class="flex justify-between text-xl font-bold">
                    <span>Total</span>
                    <span class="text-indigo-600">Rp 500.000</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection