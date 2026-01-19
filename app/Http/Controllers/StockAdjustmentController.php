<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\StockMovement;
use App\Models\StockAdjustment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockAdjustmentController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(Product $product)
    {
        return view('admin.stock.adjustments.create', compact('product'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'stock_after' => 'required|integer|min:0',
            'reason' => 'required|string|max:100',
            'note' => 'nullable|string'
        ]);

        DB::transaction(function () use ($product, $validated) {

            $stockBefore = $product->stock;
            $stockAfter = $validated['stock_after'];
            $difference = $stockAfter - $stockBefore;

            $adjustment = StockAdjustment::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'difference' => $difference,
                'reason' => $validated['reason'],
                'note' => $validated['note'] ?? null,
            ]);
            // StockMovement::TYPE_ADJUSTMENT
            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => StockMovement::TYPE_ADJUSTMENT,
                'qty' => $difference,
                'reference_id' => $adjustment->id,
                'note' => $validated['reason'],
            ]);

            $product->update([
                'stock' => $stockAfter,
            ]);
        });

        return redirect()
            ->route('settings.index')
            ->with('success', 'Stok berhasil disesuaikan');
    }
}
