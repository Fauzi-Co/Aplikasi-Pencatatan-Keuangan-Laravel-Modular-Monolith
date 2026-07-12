<?php

namespace Tests\Feature;

use App\Modules\Category\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Class CategoryTest
 * 
 * Pengujian otomatis fitur API Kategori (Modul Category).
 */
class CategoryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat token tiruan dan menyimpannya di tabel sessions untuk simulasi login.
     * 
     * @return string Token acak
     */
    private function createValidToken(): string
    {
        $token = Str::random(64);
        DB::table('sessions')->insert([
            'id'            => Str::random(40),
            'user_id'       => 1,
            'ip_address'    => '127.0.0.1',
            'user_agent'    => 'TestingAgent',
            'payload'       => base64_encode(serialize(['token' => $token])),
            'last_activity' => time(),
        ]);
        return $token;
    }

    /**
     * Test Case: Mengambil daftar kategori berhasil jika menyertakan token valid.
     */
    public function test_get_kategori_berhasil(): void
    {
        $token = $this->createValidToken();

        // Buat dummy kategori terlebih dahulu
        Category::create(['name' => 'Makanan']);
        Category::create(['name' => 'Transportasi']);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/kategori');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         '*' => ['id', 'name', 'created_at', 'updated_at']
                     ]
                 ]);

        $this->assertCount(2, $response->json('data'));
    }

    /**
     * Test Case: Mengambil daftar kategori ditolak (401) jika tanpa menyertakan token.
     */
    public function test_get_kategori_unauthorized_tanpa_token(): void
    {
        $response = $this->getJson('/api/kategori');

        $response->assertStatus(401)
                 ->assertJson(['message' => 'Unauthorized']);
    }

    /**
     * Test Case: Mengambil daftar kategori ditolak (401) jika token tidak cocok/salah.
     */
    public function test_get_kategori_unauthorized_token_salah(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer TOKEN_ASAL_ASALAN',
        ])->getJson('/api/kategori');

        $response->assertStatus(401)
                 ->assertJson(['message' => 'Unauthorized']);
    }

    /**
     * Test Case: Menyimpan kategori baru berhasil jika token valid dan input valid.
     * Response harus 201 Created dan mengembalikan data kategori yang baru dibuat.
     */
    public function test_post_kategori_berhasil_dibuat(): void
    {
        $token = $this->createValidToken();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/kategori', [
            'name' => 'Kategori Baru'
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'data' => ['id', 'name', 'created_at', 'updated_at']
                 ])
                 ->assertJsonPath('data.name', 'Kategori Baru');

        $this->assertDatabaseHas('categories', [
            'name' => 'Kategori Baru'
        ]);
    }

    /**
     * Test Case: Menyimpan kategori baru ditolak (401) jika tanpa token.
     */
    public function test_post_kategori_unauthorized_tanpa_token(): void
    {
        $response = $this->postJson('/api/kategori', [
            'name' => 'Kategori Baru'
        ]);

        $response->assertStatus(401)
                 ->assertJson(['message' => 'Unauthorized']);
    }

    /**
     * Test Case: Menyimpan kategori baru ditolak (401) jika token tidak valid.
     */
    public function test_post_kategori_unauthorized_token_salah(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer TOKEN_ASAL_ASALAN',
        ])->postJson('/api/kategori', [
            'name' => 'Kategori Baru'
        ]);

        $response->assertStatus(401)
                 ->assertJson(['message' => 'Unauthorized']);
    }

    /**
     * Test Case: Menyimpan kategori ditolak (400) jika nama kategori sudah ada.
     */
    public function test_post_kategori_duplikat_ditolak(): void
    {
        $token = $this->createValidToken();

        // Setup data kategori awal
        Category::create(['name' => 'Gaji']);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/kategori', [
            'name' => 'Gaji'
        ]);

        $response->assertStatus(400)
                 ->assertJson(['message' => 'Kategori Sudah Ada']);
    }

    /**
     * Test Case: Menyimpan kategori ditolak (422) jika nama kurang dari 3 karakter.
     */
    public function test_post_nama_kategori_terlalu_pendek(): void
    {
        $token = $this->createValidToken();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/kategori', [
            'name' => 'Hi'
        ]);

        $response->assertStatus(422);
    }

    /**
     * Test Case: Menyimpan kategori ditolak (422) jika nama lebih dari 200 karakter.
     */
    public function test_post_nama_kategori_terlalu_panjang(): void
    {
        $token = $this->createValidToken();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/kategori', [
            'name' => str_repeat('a', 201)
        ]);

        $response->assertStatus(422);
    }
}
