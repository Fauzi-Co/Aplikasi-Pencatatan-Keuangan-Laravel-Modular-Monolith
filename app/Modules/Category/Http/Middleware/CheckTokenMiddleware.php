<?php

namespace App\Modules\Category\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use App\Modules\Auth\Http\Middleware\CheckTokenMiddleware as AuthCheckTokenMiddleware;

/**
 * Class CheckTokenMiddleware
 * 
 * Middleware untuk memvalidasi token autentikasi (Bearer Token) menggunakan Laravel Sanctum.
 */
class CheckTokenMiddleware extends AuthCheckTokenMiddleware
{
    
}
