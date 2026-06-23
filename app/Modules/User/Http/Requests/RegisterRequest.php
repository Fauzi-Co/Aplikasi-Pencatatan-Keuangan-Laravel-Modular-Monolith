<?php

namespace App\Modules\User\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|min:3|max:200',
            'email'    => 'required|email|max:200|unique:users,email',
            'password' => 'required|string|min:8|max:150',
        ];
    }
}
