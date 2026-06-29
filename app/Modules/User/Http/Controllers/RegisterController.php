<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\User\Http\Requests\RegisterRequest;
use App\Modules\User\Services\RegisterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

/**
 * Controller untuk menangani registrasi user baru.
 */
class RegisterController extends Controller
{
    /**
     * Injeksi dependency RegisterService.
     */
    public function __construct(
        private RegisterService $registerService
    ) {}

    /**
     * Menangani request registrasi user.
     *
     * @param RegisterRequest $request Request yang berisi data registrasi tervalidasi
     * @return JsonResponse Respon JSON berisi status sukses
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        // Memproses registrasi menggunakan data yang tervalidasi
        $this->registerService->register($request->validated());

        return response()->json(['data' => 'OK'], 200);
    }
}
