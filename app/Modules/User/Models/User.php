<?php

namespace App\Modules\User\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Model User yang mewakili tabel 'users'.
 */
class User extends Authenticatable
{
    use HasApiTokens;
    /**
     * Nama tabel yang terkait dengan model ini.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Atribut yang harus disembunyikan dalam representasi array atau JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];
}
