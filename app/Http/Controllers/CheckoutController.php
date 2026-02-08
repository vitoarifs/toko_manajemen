<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect('/')
                ->with('error', 'Cart is empty');
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {

            $product = Product::findOrFail($productId);

            $qty = (int) $quantity;

            $subtotal = $product->price_sell * $qty;

            $cartItems[] = (object)[
                'product' => $product,
                'qty' => $qty,
                'price' => $product->price_sell,
                'subtotal' => $subtotal
            ];

            $total += $subtotal;
        }


        return view('customer.checkout', compact(
            'cartItems',
            'total'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'   => 'required',
            'phone'           => 'nullable',
            'table_number'    => 'required',
            'payment_method'  => 'required',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect('/')
                ->with('error', 'Keranjang kosong');
        }

        $order = DB::transaction(function () use ($request, $cart) {

            $total = 0;

            $products = Product::whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($cart as $productId => $qty) {

                if (!isset($products[$productId])) {
                    throw new \Exception('Produk tidak ditemukan');
                }

                if ($products[$productId]->stock < $qty) {
                    throw new \Exception(
                        "Stok {$products[$productId]->name} tidak mencukupi"
                    );
                }
            }

            $order = Order::create([
                'invoice_number' => 'INV-' . now()->format('YmdHis'),
                'customer_name'  => $request->customer_name,
                'phone'          => $request->phone,
                'table_number'   => $request->table_number,
                'notes'          => $request->notes,
                'payment_method' => $request->payment_method,
                'payment_status' => 'unpaid',
                'status'         => 'new',
                'total'          => 0,
            ]);

            foreach ($cart as $productId => $qty) {

                $product = $products[$productId];

                $subtotal = $product->price_sell * $qty;
                $total += $subtotal;

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $productId,
                    'price'      => $product->price_sell,
                    'qty'        => $qty,
                    'subtotal'   => $subtotal,
                ]);

                $product->decrement('stock', $qty);
            }

            $order->update(['total' => $total]);

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('checkout.success', $order->id);
    }


    public function success($orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);

        return view('customer.success', compact('order'));
    }
}
