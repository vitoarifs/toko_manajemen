<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use id;

class PurchaseController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(Product $product)
    {
        return view('admin.stock.purchases.create', compact('product'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'qty' => 'required|integer|min:1',
            'note'   => 'nullable|string'
        ]);

        $purchase = Purchase::create([
            'product_id' => $product->id,
            'qty'        => $validated['qty'],
            'note'       => $validated['note'] ?? null,
            'user_id'    => Auth::id(),
        ]);

        // StockMovement::TYPE_PURCHASE
        StockMovement::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'type' => StockMovement::TYPE_PURCHASE,
            'qty' => $validated['qty'],
            'reference_id' => $purchase->id,
            'note' => $validated['note'] ?? null,
        ]);

        $product->increment('stock', $validated['qty']);

        return redirect()
            ->route('settings.index')
            ->with('success', 'Produk berhasil di restok!');
    }
}
