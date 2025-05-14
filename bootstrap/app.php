<?php

use App\Http\Middleware\CheckTokenExpiry;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(CheckTokenExpiry::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->renderable(function (Throwable $th) {
            $statusCode = getStatusCode($th);
            $message = $statusCode == 404 ? DATA_NOT_FOUND_MESSAGE : $th->getMessage() ?? INTERNAL_SERVER_ERROR_MESSAGE;
            $data = $th->getTrace() ?? null;
            return response()->json([
                'success' => false,
                'message' => $message,
                'data' => $data,
            ], $statusCode);
        });
    })->create();
