<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PeranMiddleware
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        if (! $request->user() || ! in_array($request->user()->role, $peran, true)) {
            abort(403, 'Halaman ini tidak dapat diakses oleh peran Anda.');
        }

        return $next($request);
    }
}
