<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OverviewController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StockMovementController;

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
    Route::get('/messages', function () {
        return view('messages');
    })->name('messages');
    Route::resource('/settings', ProductController::class);
    Route::get('/settings/{setting}/stock', [StockMovementController::class, 'index'])->name('stock_movement.incex');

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
