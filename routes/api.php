
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\CategoryApiController;

// 1. Endpoint pengujian REST API
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'REST API Laravel 12 PWI2 berhasil berjalan!',
    ], 200);
});

// 2. Endpoint CRUD REST API Produk
Route::apiResource('products', ProductApiController::class);

// 3. Endpoint CRUD REST API Kategori
Route::apiResource('categories', CategoryApiController::class);
