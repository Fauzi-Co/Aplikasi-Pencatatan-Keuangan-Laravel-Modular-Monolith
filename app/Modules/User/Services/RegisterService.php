<?php

namespace App\Modules\User\Services;

use App\Modules\User\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

/**
 * Service untuk memproses logika bisnis pendaftaran (registrasi) user baru.
 */
class RegisterService
{
    /**
     * Injeksi dependency UserRepository.
     */
    public function __construct(
        private UserRepository $userRepository
    ) {}

    /**
     * Memproses data registrasi user baru.
     * Mengamankan password dengan hashing sebelum disimpan ke database.
     *
     * @param array $data Data registrasi (name, email, password)
     * @return void
     */
    public function register(array $data): void
    {
        $this->userRepository->create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']), // Meng-hash password untuk keamanan
        ]);
    }
}
