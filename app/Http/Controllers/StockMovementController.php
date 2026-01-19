<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use Illuminate\Http\Request;
use App\Models\StockMovement;
use App\Models\StockAdjustment;

class StockMovementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movements = StockMovement::with(['product', 'user'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.stock.movements.index', compact('movements'));
    }

    /**
     * Display the specified resource.
     */
    public function show(StockMovement $movement)
    {
        return match ($movement->type) {

            'purchase' => view(
                'admin.stock.movements.detail.purchase',
                [
                    'movement' => $movement,
                    'purchase' => Purchase::findOrFail($movement->reference_id),
                ]
            ),

            'adjustment' => view(
                'admin.stock.movements.detail.adjustment',
                [
                    'movement' => $movement,
                    'adjustment' => StockAdjustment::findOrFail($movement->reference_id),
                ]
            ),

            default => abort(404, 'Tipe histori tidak dikenali'),
        };
    }
}
