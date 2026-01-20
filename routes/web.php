<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OverviewController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\StoreSettingController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::resource('/dashboard', DashboardController::class);
    Route::resource('/overview', OverviewController::class);
    Route::get('/analytics', function () {
        return view('analytics');
    })->name('analytics');
    Route::get('/sales', function () {
        return view('sales');
    })->name('sales');
    Route::resource('history', StockMovementController::class)
        ->parameters([
            'history' => 'movement'
        ]);

    // ROUTE TOKO
    // Route::get('settings/shops/create', IdentityController::class)->name('shop.edit');
    Route::get('/settings/shops', [StoreSettingController::class, 'index'])->name('shops.index');
    Route::post('/settings/shops/store', [StoreSettingController::class, 'store'])->name('shops.store');

    Route::resource('/settings', ProductController::class);

    Route::get('/admin/stock/purchases/create/{product}', [PurchaseController::class, 'create'])->name('stock.purchases.create');
    Route::post(
        '/admin/products/{product}/stock-purchases',
        [PurchaseController::class, 'store']
    )->name('admin.stock-purchases.store');

    Route::get('/admin/stock/adjustment/create/{product}', [StockAdjustmentController::class, 'create'])->name('stock.adjustment.create');
    Route::post(
        '/admin/products/{product}/stock-adjustment',
        [StockAdjustmentController::class, 'store']
    )->name('admin.stock-adjustment.store');





    // Route::get('/overview', [ProductController::class, 'index'])
    //     ->name('overview');
    // Route::get('/analytics', [ProductController::class, 'index'])
    //     ->name('analytics');
    // Route::get('/sales', [ProductController::class, 'index'])
    //     ->name('sales');
    // Route::get('/messages', [ProductController::class, 'index'])
    //     ->name('messages');
    // Route::get('/settings', [ProductController::class, 'index'])
    //     ->name('settings');

    // Route::resource('/products', ProductController::class);
    // Route::resource('/categories', CategoryController::class);
    // Route::resource('/orders', OrderController::class);

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
