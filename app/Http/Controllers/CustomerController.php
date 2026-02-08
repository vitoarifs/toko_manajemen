<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function home()
    {
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->paginate(12);

        return view('customer.home', compact('products'));
    }

    public function cart()
    {
        $cart = session('cart', []);

        $products = Product::whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        return view('customer.cart', compact('cart', 'products'));
    }

    public function updateCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity'   => 'required|integer|min:0'
        ]);

        $cart = session('cart', []);
        $id   = $request->product_id;
        $qty  = $request->quantity;

        if ($qty > 0) {
            $cart[$id] = $qty;
        } else {
            unset($cart[$id]);
        }

        session(['cart' => $cart]);

        return response()->json([
            'cart'      => $cart,
            'totalQty'  => array_sum($cart),
            'totalItem' => count($cart),
        ]);
    }

    public function checkout()
    {
        return view('customer.checkout');
    }

    public function invoice($id)
    {
        return view('customer.invoice', compact('id'));
    }
}
