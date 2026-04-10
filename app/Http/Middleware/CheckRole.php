<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek apakah user sudah login?
        // 2. Cek apakah role user ada di dalam daftar role yang diizinkan?
        if (!auth()->check() || !in_array(auth()->user()->role, $roles)) {
            abort(403, 'Waduh Ran, kamu nggak punya akses ke halaman ini!');
        }

        return $next($request);
    }
}
