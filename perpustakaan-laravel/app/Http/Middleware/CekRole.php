<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        // Memastikan pengguna sudah login
        if (!$request->user()) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        // Memastikan role sesuai dengan hak akses
        if (!in_array($request->user()->role, $roles, true)) {
            abort(403, 'Kamu tidak memiliki hak akses.');
        }

        return $next($request);
    }
}
