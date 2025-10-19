<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;


// Route::post('/products/quick-store', [ProductController::class, 'quickStore'])->middleware('auth:sanctum');
Route::post('/products/quick-store', [ProductController::class, 'quickStore'])->name('products.quick-store');

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::apiResource('reports', ReportController::class)->except(['create', 'store', 'update', 'destroy']);
    Route::get('/reports/inventory/export', [ReportController::class, 'exportInventory'])->name('reports.inventory.export');
    Route::get('/reports/movements/export', [ReportController::class, 'exportMovements'])->name('reports.movements.export');
    Route::get('/reports/product/{product}/details', [ReportController::class, 'getProductDetails'])->name('reports.product.details');
});
