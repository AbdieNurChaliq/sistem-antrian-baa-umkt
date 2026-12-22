<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiEsp32Middleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $tokenBenar = config('services.esp32.token');
        $tokenDikirim = $request->header('X-ESP32-TOKEN');

        if (
            !$tokenBenar ||
            !$tokenDikirim ||
            !hash_equals($tokenBenar, $tokenDikirim)
        ) {
            return response()->json([
                'status' => 'error',
                'pesan' => 'Akses ditolak. Token ESP32 tidak valid.',
            ], 401);
        }

        return $next($request);
    }
}
