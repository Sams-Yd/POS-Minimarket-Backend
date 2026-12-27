<?php

namespace App\Exceptions;

use App\Helpers\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

final class ApiExceptionHandler
{
    public static function render(
        Throwable $exception,
        Request $request
    ): ?JsonResponse {
        // Membatasi response custom untuk REST API
        if (! $request->is('api', 'api/*')) {
            return null;
        }

        // Mempertahankan response HTTP yang sengaja dibuat
        if ($exception instanceof HttpResponseException) {
            return null;
        }

        // Menangani kegagalan validasi
        if ($exception instanceof ValidationException) {
            return ApiResponse::error(
                message: 'Validasi gagal.',
                status: 422,
                errors: $exception->errors()
            );
        }

        // Menangani pengguna yang belum terautentikasi
        if ($exception instanceof AuthenticationException) {
            return ApiResponse::error(
                message: 'Silakan login terlebih dahulu.',
                status: 401
            );
        }

        // Menangani pengguna tanpa hak akses
        if ($exception instanceof AuthorizationException) {
            return ApiResponse::error(
                message: 'Anda tidak memiliki hak akses.',
                status: 403
            );
        }

        // Menangani HTTP exception berdasarkan status code
        if ($exception instanceof HttpExceptionInterface) {
            $status = $exception->getStatusCode();

            $message = match ($status) {
                400 => 'Permintaan tidak valid.',
                401 => 'Silakan login terlebih dahulu.',
                403 => 'Anda tidak memiliki hak akses.',
                404 => 'Data atau endpoint tidak ditemukan.',
                405 => 'Metode HTTP tidak diizinkan.',
                409 => 'Terjadi konflik pada permintaan.',
                422 => 'Validasi gagal.',
                429 => 'Terlalu banyak permintaan.',
                500 => 'Terjadi kesalahan pada server.',
                503 => 'Layanan sementara tidak tersedia.',
                default => $status >= 500
                    ? 'Terjadi kesalahan pada server.'
                    : 'Permintaan tidak dapat diproses.',
            };

            $response = ApiResponse::error(
                message: $message,
                status: $status
            );

            // Mempertahankan header HTTP yang diperlukan client
            foreach ($exception->getHeaders() as $name => $value) {
                if (in_array(strtolower($name), [
                    'allow',
                    'retry-after',
                    'www-authenticate',
                ], true)) {
                    $response->headers->set($name, $value);
                }
            }

            return $response;
        }

        // Menyembunyikan detail internal dari response error server
        return ApiResponse::error(
            message: 'Terjadi kesalahan pada server.',
            status: 500
        );
    }
}