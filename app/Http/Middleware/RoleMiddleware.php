<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Pastikan pengguna memiliki salah satu role yang diizinkan.
     * Contoh penggunaan di route: ->middleware('role:puskesos,superadmin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Belum login
        if (! auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = auth()->user();

        // Akun dinonaktifkan
        if (! $user->is_active) {
            auth()->logout();

            return redirect()->route('login')
                ->with('error', 'Akun Anda telah dinonaktifkan. Hubungi administrator.');
        }

        // Cek role
        if (! in_array($user->role, $roles)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
