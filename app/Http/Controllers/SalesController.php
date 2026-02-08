<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use function Pest\Laravel\json;

class SalesController extends Controller
{
    public function index()
    {
        $sales = OrderItem::with('product', 'order')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.sales', compact('sales'));
    }

    public function kasir(Order $order)
    {
        $orders = Order::with('items.product')
            ->where('payment_status', 'unpaid')
            ->latest()
            ->get();

        return view('cashier.index', compact('orders'));
    }

    public function fetch()
    {
        $orders = Order::with('items.product')
            ->where('payment_status', 'unpaid')
            ->latest()
            ->get();

        return response()->json($orders);
    }

    public function pay(Order $order)
    {
        if ($order->payment_status !== 'unpaid') {
            return back()->with('error', 'Pesanan sudah diproses');
        }

        $order->update([
            'payment_status' => 'paid',
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Pembayaran berhasil diterima!');
    }

    public function destroy(Order $order)
    {
        if ($order->payment_status !== 'unpaid') {
            return back()->with('error', 'Pesanan sudah diproses');
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $item->product->increment('stock', $item->qty);
            }

            $order->update([
                'payment_status' => 'cancelled',
            ]);
        });

        return back()->with('success', 'Pesanan dibatalkan');
    }
}
