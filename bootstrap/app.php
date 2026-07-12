<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            \Illuminate\Support\Facades\Route::middleware('api')
                ->prefix('api')
                ->group(base_path('app/Modules/User/Routes/api.php'));

            \Illuminate\Support\Facades\Route::middleware('api')
                ->prefix('api')
                ->group(base_path('app/Modules/Category/Routes/api.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                $errors = $e->errors();

                // Cek apakah error berkaitan dengan email yang sudah digunakan
                if (isset($errors['email']) && in_array('The email has already been taken.', $errors['email'])) {
                    return response()->json(['data' => 'Email Sudah Terpakai'], 400);
                }

                return response()->json([
                    'data'   => 'Validation Error',
                    'errors' => $errors,
                ], 422);
            }
        });
    })->create();
