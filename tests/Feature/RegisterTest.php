<?php

namespace Tests\Feature;

use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    // ─── Test Case 1 - Registrasi Berhasil ───────────────────────────────────

    public function test_registrasi_berhasil(): void
    {
        $response = $this->postJson('/api/registrasi', [
            'name'     => 'Fauzi',
            'email'    => 'fauzi123@gmail.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
                 ->assertJson(['data' => 'OK']);

        $this->assertDatabaseHas('users', [
            'name'  => 'Fauzi',
            'email' => 'fauzi123@gmail.com',
        ]);

        $user = User::where('email', 'fauzi123@gmail.com')->first();
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    // ─── Test Case 2 - Email Sudah Digunakan ─────────────────────────────────

    public function test_email_sudah_digunakan(): void
    {
        User::create([
            'name'     => 'Fauzi',
            'email'    => 'fauzi123@gmail.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/registrasi', [
            'name'     => 'Fauzi',
            'email'    => 'fauzi123@gmail.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(400)
                 ->assertJson(['data' => 'Email Sudah Terpakai']);

        $this->assertDatabaseCount('users', 1);
    }

    // ─── Test Case 3 - Name Terlalu Pendek ───────────────────────────────────

    public function test_name_terlalu_pendek(): void
    {
        $response = $this->postJson('/api/registrasi', [
            'name'     => 'Fa',
            'email'    => 'fauzi@gmail.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('users', 0);
    }

    // ─── Test Case 4 - Format Email Tidak Valid ───────────────────────────────

    public function test_format_email_tidak_valid(): void
    {
        $response = $this->postJson('/api/registrasi', [
            'name'     => 'Fauzi',
            'email'    => 'email-salah',
            'password' => 'password123',
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('users', 0);
    }

    // ─── Test Case 5 - Password Terlalu Pendek ───────────────────────────────

    public function test_password_terlalu_pendek(): void
    {
        $response = $this->postJson('/api/registrasi', [
            'name'     => 'Fauzi',
            'email'    => 'fauzi@gmail.com',
            'password' => '123',
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('users', 0);
    }
}
