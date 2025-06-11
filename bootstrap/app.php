<?php

use App\Console\Commands\NoticationRefreshQrCodeWhenItExpiry;
use App\Http\Middleware\CheckTokenExpiry;
use Illuminate\Console\Scheduling\Schedule;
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
            $message =  $th->getMessage() ?? INTERNAL_SERVER_ERROR_MESSAGE;
            $data = config('app.env') === 'local' ? $th->getTrace() : null;
            return response()->json([
                'success' => false,
                'message' => $message,
                'data' => $data,
            ], $statusCode);
        });
    })
    ->withSchedule(function (Schedule $schedule) {
        $schedule->command('app:notication-refresh-qr-code-when-it-expiry')->everyMinute();
        $schedule->command('app:auto-close-qr-code')->everyMinute();
    })
    ->create();
