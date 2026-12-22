<?php

use App\Http\Controllers\Api\AiRecommendController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\OrderController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function (): void {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Manajemen Menu (tidak ada DELETE permanen, hanya nonaktifkan)
    Route::get('/menus', [MenuController::class, 'index']);
    Route::post('/menus', [MenuController::class, 'store']);
    Route::put('/menus/{menu}', [MenuController::class, 'update']);
    Route::patch('/menus/{menu}/status', [MenuController::class, 'toggleStatus']);

    // Manajemen Pesanan, Dapur, dan Riwayat
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);
    Route::get('/kitchen', [OrderController::class, 'kitchen']);
    Route::get('/history', [OrderController::class, 'history']);

    // Rekomendasi Menu AI via OmniRoute
    Route::post('/ai/recommend', [AiRecommendController::class, 'recommend']);
});
