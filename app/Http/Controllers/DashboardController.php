<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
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

        return view('admin.dashboard', compact(
            'totalPriceSell',
            'totalCapital',
            'totalProduct',
            'lowStockCount',
            'lowStockProducts'
        ));
    }
}
