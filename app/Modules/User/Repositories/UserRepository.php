<?php

namespace App\Modules\User\Repositories;

use App\Modules\User\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

    /**
     * Menyimpan session login user ke dalam tabel sessions.
     *
     * @param int $userId ID dari user yang login
     * @param string $token Token autentikasi unik yang digenerate
     * @return void
     */
    public function saveSession(int $userId, string $token): void
    {
        DB::table('sessions')->insert([
            'id'            => Str::random(40),
            'user_id'       => $userId,
            'ip_address'    => request()->ip(),
            'user_agent'    => request()->userAgent(),
            'payload'       => base64_encode(serialize(['token' => $token])),
            'last_activity' => time(),
        ]);
    }
}
