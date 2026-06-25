<?php

namespace App\Modules\User\Services;

use App\Modules\User\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LoginService
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    /**
     * Login user dan kembalikan token autentikasi.
     *
     * @return string|null Token jika berhasil, null jika gagal
     */
    public function login(array $data): ?string
    {
        $user = $this->userRepository->findByEmail($data['email']);

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return null;
        }

        $token = Str::random(64);

        $this->userRepository->saveSession($user->id, $token);

        return $token;
    }
}
