<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Illuminate\Http\Request;
use App\Support\ApiResponse;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
        $exceptions->render(function (Throwable $e, Request $request) {

            // if (! $request->expectsJson()) {
            //     return null;
            // }
            
            // 422 — валидация
            if ($e instanceof ValidationException) {
                return ApiResponse::error(
                    'Validation error',
                    422,
                    $e->errors()
                );
            }

            // 404 — модель не найдена
            if ($e instanceof ModelNotFoundException) {
                return ApiResponse::error(
                    'Resource not found',
                    404
                );
            }

            // HTTP ошибки (403, 401, 404 и т.д.)
            if ($e instanceof HttpExceptionInterface) {
                return ApiResponse::error(
                    $e->getMessage() ?: 'HTTP error',
                    $e->getStatusCode()
                );
            }

            // 500
            return ApiResponse::error(
                config('app.debug') ? $e->getMessage() : 'Server Error',
                500
            );

        });
    })->create();
