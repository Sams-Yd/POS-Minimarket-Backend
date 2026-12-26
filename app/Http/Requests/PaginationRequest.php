<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaginationRequest extends FormRequest
{
    // Otorisasi modul bisnis ditangani secara terpisah
    public function authorize(): bool
    {
        return true;
    }

    // Memvalidasi parameter pagination
    public function rules(): array
    {
        return [
            'page' => [
                'sometimes',
                'required',
                'integer',
                'min:1',
            ],
            'per_page' => [
                'sometimes',
                'required',
                'integer',
                'min:1',
                'max:100',
            ],
        ];
    }

    // Menyediakan pesan validasi dalam bahasa Indonesia
    public function messages(): array
    {
        return [
            'page.required' => 'Nomor halaman wajib diisi.',
            'page.integer' => 'Nomor halaman harus berupa bilangan bulat.',
            'page.min' => 'Nomor halaman minimal 1.',
            'per_page.required' => 'Jumlah data per halaman wajib diisi.',
            'per_page.integer' => 'Jumlah data per halaman harus berupa bilangan bulat.',
            'per_page.min' => 'Jumlah data per halaman minimal 1.',
            'per_page.max' => 'Jumlah data per halaman maksimal 100.',
        ];
    }

    // Mengambil nomor halaman yang sudah divalidasi
    public function pageNumber(): int
    {
        return (int) $this->validated('page', 1);
    }

    // Mengambil jumlah data per halaman yang sudah divalidasi
    public function perPage(): int
    {
        return (int) $this->validated('per_page', 15);
    }
}