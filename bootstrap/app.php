
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
    ->withMiddleware(function (Middleware $middleware) {

        // Konfigurasi Trusted Proxies untuk Cloudflare Tunnel
        $middleware->trustProxies(
            at: ['127.0.0.1', '::1'],
            headers: Request::HEADER_X_FORWARDED_FOR |
                     Request::HEADER_X_FORWARDED_HOST |
                     Request::HEADER_X_FORWARDED_PORT |
                     Request::HEADER_X_FORWARDED_PROTO
        );

        // Pengecualian CSRF untuk API ESP32
        $middleware->validateCsrfTokens(except: [
            'api/panggil-antrian',
            'api/selesaikan-antrian',
        ]);

        // Middleware khusus
        $middleware->alias([
            'petugas' => \App\Http\Middleware\PetugasMiddleware::class,
            'esp32' => \App\Http\Middleware\ApiEsp32Middleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
