<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PosController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;

Route::get('/', [PosController::class, 'index'])->name('home');
Route::get('/pos', [PosController::class, 'index'])->name('pos');

// Resources
Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);
Route::post('products/{product}/adjust-stock', [ProductController::class, 'adjustStock'])->name('products.adjust-stock');

// Reports
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

// API Routes for product CRUD & data sync
Route::prefix('api')->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('api.products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('api.products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('api.products.show');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('api.products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('api.products.destroy');
    
    // Orders
    Route::post('/orders', [\App\Http\Controllers\OrderController::class, 'store'])->name('api.orders.store');
});
