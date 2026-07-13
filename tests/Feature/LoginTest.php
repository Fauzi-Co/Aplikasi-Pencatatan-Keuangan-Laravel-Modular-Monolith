<?php

namespace Tests\Feature;

use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    // ─── Test Case 1 - Login Berhasil ────────────────────────────────────────

    public function test_login_berhasil(): void
    {
        User::create([
            'name'     => 'Fauzi',
            'email'    => 'fauzi123@gmail.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email'    => 'fauzi123@gmail.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['data']);

        $this->assertNotNull($response->json('data'));
        $this->assertIsString($response->json('data'));

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => User::where('email', 'fauzi123@gmail.com')->first()->id,
            'tokenable_type' => User::class,
        ]);
    }

    // ─── Test Case 2 - Email Tidak Ditemukan ─────────────────────────────────

    public function test_email_tidak_ditemukan(): void
    {
        $response = $this->postJson('/api/login', [
            'email'    => 'tidakada@gmail.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(401)
                 ->assertJson(['data' => 'Email Atau Password Salah']);
    }

    // ─── Test Case 3 - Password Salah ────────────────────────────────────────

    public function test_password_salah(): void
    {
        User::create([
            'name'     => 'Fauzi',
            'email'    => 'fauzi123@gmail.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email'    => 'fauzi123@gmail.com',
            'password' => 'passwordsalah',
        ]);

        $response->assertStatus(401)
                 ->assertJson(['data' => 'Email Atau Password Salah']);
    }

    // ─── Test Case 4 - Format Email Tidak Valid ───────────────────────────────

    public function test_format_email_tidak_valid(): void
    {
        $response = $this->postJson('/api/login', [
            'email'    => 'email-salah',
            'password' => 'password123',
        ]);

        $response->assertStatus(422);
    }

    // ─── Test Case 5 - Password Terlalu Pendek ───────────────────────────────

    public function test_password_terlalu_pendek(): void
    {
        $response = $this->postJson('/api/login', [
            'email'    => 'fauzi123@gmail.com',
            'password' => '123',
        ]);

        $response->assertStatus(422);
    }
}
