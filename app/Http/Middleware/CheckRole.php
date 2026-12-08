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
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Admin has full access to all areas
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Parse roles — middleware called as role:petugas,admin gives $roles = ['petugas,admin']
        // So we need to explode each element by comma
        $allRoles = collect($roles)->flatMap(fn($r) => explode(',', $r))->map(fn($r) => trim($r))->toArray();

        // Check if user's role is in the allowed roles
        if (!in_array($user->role, $allRoles)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akses ditolak untuk role ini.'], 403);
            }
            if ($user->role === 'petugas') {
                return redirect()->route('petugas.dashboard')->with('error', 'Akses ditolak: Menu tersebut khusus Administrator. Anda dialihkan ke Dashboard Petugas.');
            }
            return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin untuk mengakses halaman tersebut.');
        }

        return $next($request);
    }
}
