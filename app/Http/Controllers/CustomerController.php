<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function home()
    {
        $products = Product::where('is_active', true)->where('stock', '>', 0)
            ->paginate(12);
        return view('customer.home', compact('products'));
    }

    public function cart()
    {
        return view('customer.cart');
    }

    public function updateCart(Request $request)
    {
        $cart = session()->get('cart', []);
        $id = $request->product_id;
        $quantity = $request->quantity;

        if ($quantity > 0) {
            $cart[$id] = [
                "id" => $id,
                "quantity" => $quantity,
            ];
        } else {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);
        return response()->json(['message' => 'Cart updated!', 'cart_count' => count($cart)]);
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
