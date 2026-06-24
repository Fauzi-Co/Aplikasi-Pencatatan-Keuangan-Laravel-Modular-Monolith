<?php

namespace App\Modules\User\Repositories;

use App\Modules\User\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserRepository
{
    public function create(array $data): User
    {
        return User::create($data);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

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
