<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    // Login dapat diakses tanpa autentikasi
    public function authorize(): bool
    {
        return true;
    }

    // Aturan validasi input login
    public function rules(): array
    {
        return [
            'username' => [
                'required',
                'string',
                'max:64',
            ],
            'password' => [
                'required',
                'string',
                'max:255',
            ],
        ];
    }

    // Pesan validasi bahasa Indonesia
    public function messages(): array
    {
        return [
            'username.required' => 'Username wajib diisi.',
            'username.string' => 'Username harus berupa teks.',
            'username.max' => 'Username maksimal 64 karakter.',

            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Password harus berupa teks.',
            'password.max' => 'Password maksimal 255 karakter.',
        ];
    }
}