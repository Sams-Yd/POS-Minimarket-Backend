<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

final class ApiResponse
{
    // Membentuk response sukses
    public static function success(
        mixed $data = null,
        string $message = 'Berhasil.',
        int $status = 200
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    // Membentuk response gagal
    public static function error(
        string $message,
        int $status,
        ?array $errors = null
    ): JsonResponse {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $status);
    }

    // Membentuk response daftar data berhalaman
    public static function paginated(
        LengthAwarePaginator $paginator,
        string $message = 'Data berhasil ditampilkan.'
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => array_values($paginator->items()),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }
}