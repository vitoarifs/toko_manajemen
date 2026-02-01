<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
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

        $totalCategory = Category::withCount('products')->get();

        return view('admin.dashboard', compact(
            'totalPriceSell',
            'totalCapital',
            'totalProduct',
            'totalCategory'
        ));
    }
}
