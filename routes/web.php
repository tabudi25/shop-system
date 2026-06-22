<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::post('/products/import', [ProductController::class, 'import'])->name('products.import');
Route::get('/products/export', [ProductController::class, 'export'])->name('products.export');
