<?php

use App\Modules\User\Http\Controllers\LoginController;
use App\Modules\User\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

// Rute untuk registrasi user baru
Route::post('/registrasi', [RegisterController::class, 'register']);

// Rute untuk autentikasi/login user
Route::post('/login', [LoginController::class, 'login']);
