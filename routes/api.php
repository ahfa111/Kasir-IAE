<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/products', [ProductController::class, 'apiIndex']);
Route::post('/transactions', [TransactionController::class, 'storeApi']);
Route::get('/transactions', [TransactionController::class, 'apiIndex']);
Route::post('/payment/callback', [TransactionController::class, 'callback']);
