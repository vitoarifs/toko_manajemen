<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OverviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalPriceSell = Product::sum(DB::raw('price_sell * stock'));
        $totalCapital  = Product::sum(DB::raw('price_buy * stock'));
        $totalProduct = Product::count();

        $lowStockProducts = Product::where('stock', '<', 10)->get();
        $lowStockCount = $lowStockProducts->count();

        return view('admin.overview', compact(
            'totalPriceSell',
            'totalCapital',
            'totalProduct',
            'lowStockCount',
            'lowStockProducts'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
