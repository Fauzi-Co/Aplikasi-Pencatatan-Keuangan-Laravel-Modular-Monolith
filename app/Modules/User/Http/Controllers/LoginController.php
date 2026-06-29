<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\User\Http\Requests\LoginRequest;
use App\Modules\User\Services\LoginService;
use Illuminate\Http\JsonResponse;

/**
 * Controller untuk menangani proses autentikasi (login) user.
 */
class LoginController extends Controller
{
    /**
     * Injeksi dependency LoginService.
     */
    public function __construct(
        private LoginService $loginService
    ) {}

    /**
     * Menangani request login user.
     *
     * @param LoginRequest $request Request berisi email dan password
     * @return JsonResponse Respon JSON berisi token jika sukses, atau pesan error jika gagal
     */
    public function login(LoginRequest $request): JsonResponse
    {
        // Mencoba login dan mendapatkan token
        $token = $this->loginService->login($request->validated());

        // Jika login gagal (kombinasi email & password salah)
        if ($token === null) {
            return response()->json(['data' => 'Email Atau Password Salah'], 401);
        }

        // Jika berhasil, kembalikan token
        return response()->json(['data' => $token], 200);
    }
}
