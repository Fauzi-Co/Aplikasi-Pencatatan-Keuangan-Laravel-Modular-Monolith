<?php

namespace App\Modules\Category\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class CheckTokenMiddleware
 * 
 * Middleware untuk memvalidasi token autentikasi (Bearer Token) dari database sessions.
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
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Serialisasi dan encode payload token yang dicari
        $payload = base64_encode(serialize(['token' => $token]));

        // Cek apakah data session token tersebut ada di database
        $sessionExists = DB::table('sessions')->where('payload', $payload)->exists();

        if (!$sessionExists) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
