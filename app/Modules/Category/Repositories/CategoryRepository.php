<?php

namespace App\Modules\Category\Repositories;

use App\Modules\Category\Models\Category;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class CategoryRepository
 * 
 * Menangani akses data langsung ke tabel 'categories' di database.
 */
class CategoryRepository
{
    /**
     * Mengambil semua data kategori aktif.
     * 
     * @return Collection<int, Category>
     */
    public function getAll(): Collection
    {
        return Category::all();
    }

    /**
     * Mencari kategori berdasarkan nama.
     * 
     * @param string $name Nama kategori yang dicari
     * @return Category|null
     */
    public function findByName(string $name): ?Category
    {
        return Category::where('name', $name)->first();
    }

    /**
     * Menyimpan kategori baru ke database.
     * 
     * @param array $data Data nama kategori
     * @return Category
     */
    public function create(array $data): Category
    {
        return Category::create($data);
    }
}
