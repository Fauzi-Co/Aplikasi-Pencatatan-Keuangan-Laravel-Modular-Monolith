<?php

use App\Modules\Category\Http\Controllers\CategoryController;
use App\Modules\Category\Http\Middleware\CheckTokenMiddleware;
use Illuminate\Support\Facades\Route;

// Endpoint dengan proteksi token (CheckTokenMiddleware)
Route::middleware([CheckTokenMiddleware::class])->group(function () {
    Route::get('/kategori', [CategoryController::class, 'index']);
    Route::post('/kategori', [CategoryController::class, 'store']);
});
