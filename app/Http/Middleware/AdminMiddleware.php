<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isStaff()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk admin dan petugas.');
        }

        return $next($request);
    }
}
