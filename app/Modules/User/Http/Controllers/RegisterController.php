<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\User\Http\Requests\RegisterRequest;
use App\Modules\User\Services\RegisterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    public function __construct(
        private RegisterService $registerService
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $this->registerService->register($request->validated());

        return response()->json(['data' => 'OK'], 200);
    }
}
