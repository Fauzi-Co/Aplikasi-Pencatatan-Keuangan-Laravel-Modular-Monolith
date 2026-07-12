<?php

namespace App\Modules\Category\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Category
 * 
 * Merepresentasikan tabel 'categories' di database dengan dukungan Soft Deletes.
 */
class Category extends Model
{
    use SoftDeletes;

    /**
     * Nama tabel yang dikaitkan dengan model ini.
     * 
     * @var string
     */
    protected $table = 'categories';

    /**
     * Atribut yang dapat diisi secara massal.
     * 
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
    ];
}
