<?php

namespace App\Http\Controllers;

use Midtrans\Snap;
use Midtrans\Config;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MidtransController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = config('midtrans.is_sanitized');
        Config::$is3ds        = config('midtrans.is_3ds');
    }

    public function checkout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect('/')->with('error', 'Cart kosong');
        }

        return view('checkout');
    }

    public function pay(Request $request)
    {
        $cart = session('cart');

        DB::transaction(function () use ($request, $cart, &$snapToken, &$order) {

            $total = 0;

            foreach ($cart as $productId => $qty) {
                $product = Product::findOrFail($productId);
                $total += $product->price_sell * $qty;
            }

            // 1️⃣ buat order
            $order = Order::create([
                'invoice_number' => 'INV-' . time(),
                'customer_name'  => $request->customer_name,
                'phone'          => $request->phone,
                'address'        => $request->address,
                'total'          => $total,
                'payment_status' => 'pending',
                'payment_method' => 'midtrans',
            ]);

            // 2️⃣ order items
            foreach ($cart as $productId => $qty) {
                $product = Product::findOrFail($productId);

                OrderItem::create([
                    'order_id'  => $order->id,
                    'product_id' => $productId,
                    'price'     => $product->price_sell,
                    'qty'       => $qty,
                    'subtotal'  => $product->price_sell * $qty
                ]);
            }

            // 3️⃣ Midtrans
            $params = [
                'transaction_details' => [
                    'order_id'     => $order->invoice_number,
                    'gross_amount' => $total,
                ],
                'customer_details' => [
                    'first_name' => $request->customer_name,
                    'phone'      => $request->phone,
                ]
            ];

            $snapToken = Snap::getSnapToken($params);
        });

        return view('payment', compact('snapToken', 'order'));
    }
}
