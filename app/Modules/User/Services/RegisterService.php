<?php

namespace App\Modules\User\Services;

use App\Modules\User\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class RegisterService
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function register(array $data): void
    {
        $this->userRepository->create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
