<?php

namespace App\Modules\Category\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Category\Http\Requests\CategoryRequest;
use App\Modules\Category\Services\CategoryService;
use Illuminate\Http\JsonResponse;

/**
 * Class CategoryController
 * 
 * Mengontrol request API untuk fitur Kategori.
 */
class CategoryController extends Controller
{
    /**
     * Konstruktor untuk injeksi dependensi CategoryService.
     * 
     * @param CategoryService $categoryService
     */
    public function __construct(
        private CategoryService $categoryService
    ) {}

    /**
     * Menampilkan daftar semua kategori aktif.
     * 
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $categories = $this->categoryService->getAll();

        // Map kategori ke format yang diinginkan
        $formatted = $categories->map(function ($category) {
            return [
                'id'         => $category->id,
                'name'       => $category->name,
                'created_at' => $category->created_at,
                'updated_at' => $category->updated_at,
            ];
        })->toArray();

        return response()->json(['data' => $formatted], 200);
    }

    /**
     * Menyimpan kategori baru ke database.
     * 
     * @param CategoryRequest $request Request berisi name tervalidasi
     * @return JsonResponse
     */
    public function store(CategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->store($request->validated());

        if (!$category) {
            return response()->json(['message' => 'Kategori Sudah Ada'], 400);
        }

        return response()->json([
            'data' => [
                'id'         => $category->id,
                'name'       => $category->name,
                'created_at' => $category->created_at,
                'updated_at' => $category->updated_at,
            ]
        ], 201);
    }
}
