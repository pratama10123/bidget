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
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $petugas = auth('petugas')->user();

        if (!$petugas) {
            abort(403, 'Akses ditolak.');
        }

        $level = $petugas->level->level ?? null;

        if (!$level || $level !== $role) {
            abort(403, 'Anda tidak memiliki hak akses yang sesuai.');
        }

        return $next($request);
    }
}
