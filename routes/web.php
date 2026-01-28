<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Route::resource('products', ProductController::class);

Route::get('/', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'postProduct']);
Route::patch('/products/status/{id}', [ProductController::class, 'updateStatus']);
Route::get('/products/update/{id}', [ProductController::class, 'edit']);
Route::patch('/products/update/{id}', [ProductController::class, 'updateProduct']);
Route::delete('/products/delete/{id}', [ProductController::class, 'deleteProduct']);