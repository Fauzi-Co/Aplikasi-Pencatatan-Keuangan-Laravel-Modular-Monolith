<?php

namespace App\Modules\Category\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class CheckTokenMiddleware
 * 
 * Middleware untuk memvalidasi token autentikasi (Bearer Token) menggunakan Laravel Sanctum.
 */
class CheckTokenMiddleware
{
    /**
     * Memproses request yang masuk.
     * 
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth('sanctum')->check()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Set user terautentikasi ke request saat ini
        $request->setUserResolver(fn () => auth('sanctum')->user());

        return $next($request);
    }
}
