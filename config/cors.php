<?php

return [
    // CORS hanya berlaku pada REST API
    'paths' => ['api/*'],

    'allowed_methods' => [
        'GET',
        'HEAD',
        'POST',
        'PUT',
        'PATCH',
        'DELETE',
        'OPTIONS',
    ],

    // Membaca daftar origin yang diizinkan dari environment
    'allowed_origins' => array_values(array_filter(
        array_map('trim', explode(',', (string) env('CORS_ALLOWED_ORIGINS', '')))
    )),

    'allowed_origins_patterns' => [],

    'allowed_headers' => [
        'Accept',
        'Authorization',
        'Content-Type',
        'X-Requested-With',
        'Idempotency-Key',
    ],

    'exposed_headers' => [],

    'max_age' => 600,

    // MVP menggunakan Bearer Token, bukan credential cookie
    'supports_credentials' => false,
];