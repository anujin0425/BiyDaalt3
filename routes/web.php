<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/seed/categories', [ProductController::class, 'seedCategories']);
Route::get('/seed/products', [ProductController::class, 'seedProducts']);

Route::get('/products', [ProductController::class, 'getAllProducts']);
Route::get('/products/add', [ProductController::class, 'addProduct']);
Route::get('/products/update/{id}', [ProductController::class, 'updateProduct']);
Route::get('/products/delete/{id}', [ProductController::class, 'deleteProduct']);

Route::get('/category/{category_id}/products', [ProductController::class, 'categoryProducts']);
Route::get('/products/available', [ProductController::class, 'availableProducts']);
Route::get('/products/formatted-price', [ProductController::class, 'priceFormatted']);
Route::get('/products/paginate', [ProductController::class, 'paginatedProducts']);
