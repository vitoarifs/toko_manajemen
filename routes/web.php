<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OverviewController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\StoreSettingController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| CUSTOMER (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::get('/', [CustomerController::class, 'home'])->name('home');

Route::get('/cart', [CustomerController::class, 'cart'])->name('cart');
Route::post('/cart/update', [CustomerController::class, 'updateCart'])
    ->name('cart.update');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])
    ->name('checkout.success');

Route::get('/invoice/{id}', [CustomerController::class, 'invoice'])
    ->name('invoice');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('/dashboard', DashboardController::class);
    Route::resource('/overview', OverviewController::class);

    Route::get('/sales', [SalesController::class, 'index'])->name('sales');

    Route::resource('history', StockMovementController::class)
        ->parameters(['history' => 'movement']);

    Route::get('/settings/shops', [StoreSettingController::class, 'index'])->name('shops.index');
    Route::post('/settings/shops/store', [StoreSettingController::class, 'store'])->name('shops.store');

    Route::resource('/settings', ProductController::class);
    Route::post('/settings/{id}/activate', [ProductController::class, 'activate'])
        ->name('settings.activate');

    Route::get('/admin/stock/purchases/create/{product}', [PurchaseController::class, 'create'])
        ->name('stock.purchases.create');
    Route::post('/admin/products/{product}/stock-purchases', [PurchaseController::class, 'store'])
        ->name('admin.stock-purchases.store');

    Route::get('/admin/stock/adjustment/create/{product}', [StockAdjustmentController::class, 'create'])
        ->name('stock.adjustment.create');
    Route::post('/admin/products/{product}/stock-adjustment', [StockAdjustmentController::class, 'store'])
        ->name('admin.stock-adjustment.store');
});

/*
|--------------------------------------------------------------------------
| KASIR
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:kasir,admin'])->group(function () {

    Route::get('/kasir', [SalesController::class, 'kasir'])->name('kasir.index');

    Route::post('/kasir/{order}/pay', [SalesController::class, 'pay'])
        ->name('kasir.pay');

    Route::delete('/kasir/{order}', [SalesController::class, 'destroy'])
        ->name('kasir.delete');
});

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
