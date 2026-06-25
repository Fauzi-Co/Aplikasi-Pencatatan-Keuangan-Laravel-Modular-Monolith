<?php

use App\Modules\User\Http\Controllers\LoginController;
use App\Modules\User\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::post('/registrasi', [RegisterController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);
