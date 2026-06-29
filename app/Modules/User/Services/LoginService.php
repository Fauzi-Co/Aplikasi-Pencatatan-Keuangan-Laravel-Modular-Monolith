<?php

namespace App\Modules\User\Services;

use App\Modules\User\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Service untuk memproses logika bisnis autentikasi (login) user.
 */
class LoginService
{
    /**
     * Injeksi dependency UserRepository.
     */
    public function __construct(
        private UserRepository $userRepository
    ) {}

    /**
     * Login user dan kembalikan token autentikasi.
     *
     * @param array $data Data login berisi email dan password
     * @return string|null Token jika berhasil, null jika gagal
     */
    public function login(array $data): ?string
    {
        // Cari user berdasarkan email
        $user = $this->userRepository->findByEmail($data['email']);

        // Validasi keberadaan user dan kecocokan password
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return null;
        }

        // Generate token acak sepanjang 64 karakter
        $token = Str::random(64);

        // Simpan token ke database session
        $this->userRepository->saveSession($user->id, $token);

        return $token;
    }
}
