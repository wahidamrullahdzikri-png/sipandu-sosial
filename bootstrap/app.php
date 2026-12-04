<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Percayai header reverse proxy (Ngrok, Vercel, Cloudflare, dll.)
        $middleware->trustProxies(at: '*');

        // Daftarkan alias middleware role
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // Atur pengalihan otomatis saat sudah login / belum login
        $middleware->redirectTo(
            guests: '/login',
            users: function (Request $request) {
                $user = $request->user();
                return match ($user?->role) {
                    'puskesos' => route('puskesos.dashboard'),
                    'dinsos' => route('dinsos.dashboard'),
                    'superadmin' => route('superadmin.dashboard'),
                    default => route('masyarakat.dashboard'),
                };
            }
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
