<?php

namespace Tests\Unit;

use App\Helpers\ApiResponse;
use Tests\TestCase;

class ApiResponseTest extends TestCase
{
    // Menguji response sukses
    public function test_success_response(): void
    {
        $response = ApiResponse::success(
            data: ['id' => 1],
            message: 'Data berhasil ditampilkan.'
        );

        $this->assertSame(200, $response->getStatusCode());

        $this->assertSame([
            'success' => true,
            'message' => 'Data berhasil ditampilkan.',
            'data' => ['id' => 1],
        ], $response->getData(true));
    }

    // Menguji response pembuatan data
    public function test_created_response(): void
    {
        $response = ApiResponse::success(
            data: ['id' => 1],
            message: 'Data berhasil dibuat.',
            status: 201
        );

        $this->assertSame(201, $response->getStatusCode());

        $this->assertSame([
            'success' => true,
            'message' => 'Data berhasil dibuat.',
            'data' => ['id' => 1],
        ], $response->getData(true));
    }

    // Menguji response gagal
    public function test_error_response(): void
    {
        $response = ApiResponse::error(
            message: 'Data tidak ditemukan.',
            status: 404
        );

        $this->assertSame(404, $response->getStatusCode());

        $this->assertSame([
            'success' => false,
            'message' => 'Data tidak ditemukan.',
        ], $response->getData(true));
    }

    // Menguji response validasi
    public function test_validation_error_response(): void
    {
        $response = ApiResponse::error(
            message: 'Validasi gagal.',
            status: 422,
            errors: [
                'name' => ['Nama wajib diisi.'],
            ]
        );

        $this->assertSame(422, $response->getStatusCode());

        $this->assertSame([
            'success' => false,
            'message' => 'Validasi gagal.',
            'errors' => [
                'name' => ['Nama wajib diisi.'],
            ],
        ], $response->getData(true));
    }
}