<?php

namespace App\Modules\Category\Services;

use App\Modules\Category\Models\Category;
use App\Modules\Category\Repositories\CategoryRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;

/**
 * Class CategoryService
 * 
 * Mengelola logika bisnis untuk entitas Kategori.
 */
class CategoryService
{
    /**
     * Konstruktor untuk injeksi dependensi CategoryRepository.
     * 
     * @param CategoryRepository $categoryRepository
     */
    public function __construct(
        private CategoryRepository $categoryRepository
    ) {}

    /**
     * Mengambil seluruh daftar kategori aktif.
     * 
     * @return Collection
     */
    public function getAll(): Collection
    {
        return $this->categoryRepository->getAll();
    }

    /**
     * Memproses logika bisnis penyimpanan kategori baru.
     * Menggunakan try/catch untuk menangani constraint violation (duplikasi nama).
     * 
     * @param array $data Data nama kategori tervalidasi
     * @return Category|null Category jika berhasil disimpan, null jika kategori sudah ada
     */
    public function store(array $data): ?Category
    {
        try {
            return $this->categoryRepository->create([
                'name' => $data['name'],
            ]);
        } catch (QueryException $e) {
            // Error code 23000 = integrity constraint violation (duplicate entry)
            if ($e->errorInfo[0] === '23000') {
                return null;
            }

            throw $e;
        }
    }
}
