<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PetugasMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('petugas_login')) {
            return redirect('/petugas/login')
                ->with('error', 'Silakan login sebagai petugas terlebih dahulu.');
        }

        return $next($request);
    }
}
