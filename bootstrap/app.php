<?php

use App\Exceptions\ApiExceptionHandler;
use App\Http\Middleware\ApiRequestLogger;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        // Registrasi route aplikasi dan REST API
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        apiPrefix: 'api',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Mendaftarkan logging pada kelompok route API
        $middleware->appendToGroup('api', [
            ApiRequestLogger::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Memastikan error REST API menggunakan JSON
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, \Throwable $exception): bool =>
                $request->is('api', 'api/*') || $request->expectsJson()
        );

        // Mengarahkan exception API ke handler terpusat
        $exceptions->render(
            fn (\Throwable $exception, Request $request) =>
                ApiExceptionHandler::render($exception, $request)
        );
    })->create();