<?php

namespace App\Modules\User\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FormRequest untuk validasi data login user.
 */
class LoginRequest extends FormRequest
{
    /**
     * Menentukan apakah user diizinkan untuk membuat request ini.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Menentukan aturan validasi yang berlaku untuk request ini.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'email'    => 'required|email|max:200',
            'password' => 'required|string|min:8|max:150',
        ];
    }
}
