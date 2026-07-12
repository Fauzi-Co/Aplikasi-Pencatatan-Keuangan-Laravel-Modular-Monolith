<?php

namespace App\Modules\User\Repositories;

use App\Modules\User\Models\User;

/**
 * Repositori untuk menangani semua operasi database terkait User dan Sesi User.
 */
class UserRepository
{
    /**
     * Membuat record user baru di database.
     *
     * @param array $data Data user baru (name, email, password)
     * @return User Instance dari model User yang baru dibuat
     */
    public function create(array $data): User
    {
        return User::create($data);
    }

    /**
     * Mencari user berdasarkan email.
     *
     * @param string $email Email user yang dicari
     * @return User|null Model User jika ditemukan, null jika tidak ditemukan
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }
}
