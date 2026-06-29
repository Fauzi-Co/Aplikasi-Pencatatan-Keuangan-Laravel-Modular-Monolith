<?php

namespace App\Modules\Category\Services;

use App\Modules\Category\Repositories\CategoryRepository;
use Illuminate\Database\Eloquent\Collection;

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
     * Melakukan pengecekan duplikasi nama kategori terlebih dahulu.
     * 
     * @param array $data Data nama kategori tervalidasi
     * @return bool True jika berhasil disimpan, false jika kategori sudah ada
     */
    public function store(array $data): bool
    {
        $existingCategory = $this->categoryRepository->findByName($data['name']);

        if ($existingCategory) {
            return false;
        }

        $this->categoryRepository->create([
            'name' => $data['name'],
        ]);

        return true;
    }
}
