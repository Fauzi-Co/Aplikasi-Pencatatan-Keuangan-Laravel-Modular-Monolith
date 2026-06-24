<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\User\Http\Requests\LoginRequest;
use App\Modules\User\Services\LoginService;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    public function __construct(
        private LoginService $loginService
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $token = $this->loginService->login($request->validated());

        if ($token === null) {
            return response()->json(['data' => 'Email Atau Password Salah'], 401);
        }

        return response()->json(['data' => $token], 200);
    }
}
