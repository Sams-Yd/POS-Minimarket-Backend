<?php

namespace Tests\Feature;

use App\Helpers\ApiResponse;
use App\Http\Requests\PaginationRequest;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PaginationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Route sementara khusus pengujian
        Route::get('/api/v1/_test/pagination', function (
            PaginationRequest $request
        ) {
            return ApiResponse::success([
                'page' => $request->pageNumber(),
                'per_page' => $request->perPage(),
            ]);
        });
    }

    // Menguji struktur response pagination
    public function test_paginated_response(): void
    {
        $paginator = new LengthAwarePaginator(
            items: [
                ['id' => 3],
                ['id' => 4],
            ],
            total: 5,
            perPage: 2,
            currentPage: 2
        );

        $response = ApiResponse::paginated($paginator);

        $this->assertSame(200, $response->getStatusCode());

        $this->assertSame([
            'success' => true,
            'message' => 'Data berhasil ditampilkan.',
            'data' => [
                ['id' => 3],
                ['id' => 4],
            ],
            'meta' => [
                'current_page' => 2,
                'per_page' => 2,
                'total' => 5,
                'last_page' => 3,
            ],
        ], $response->getData(true));
    }

    // Menguji nilai pagination bawaan
    public function test_default_pagination(): void
    {
        $this->getJson('/api/v1/_test/pagination')
            ->assertOk()
            ->assertJsonPath('data.page', 1)
            ->assertJsonPath('data.per_page', 15);
    }

    // Menguji pagination dengan parameter valid
    public function test_custom_pagination(): void
    {
        $this->getJson('/api/v1/_test/pagination?page=2&per_page=20')
            ->assertOk()
            ->assertJsonPath('data.page', 2)
            ->assertJsonPath('data.per_page', 20);
    }

    // Menolak nomor halaman kurang dari satu
    public function test_invalid_page(): void
    {
        $this->getJson('/api/v1/_test/pagination?page=0')
            ->assertStatus(422)
            ->assertJsonValidationErrors('page');
    }

    // Menolak jumlah data yang melebihi batas
    public function test_excessive_per_page(): void
    {
        $this->getJson('/api/v1/_test/pagination?per_page=101')
            ->assertStatus(422)
            ->assertJsonValidationErrors('per_page');
    }

    // Menolak parameter yang bukan bilangan bulat
    public function test_non_integer_parameters(): void
    {
        $this->getJson('/api/v1/_test/pagination?page=abc&per_page=xyz')
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'page',
                'per_page',
            ]);
    }
}