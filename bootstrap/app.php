<?php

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
        // Trust semua reverse proxy (Cloudflare Tunnel, nanti Nginx/load
        // balancer di production) supaya Laravel baca header
        // X-Forwarded-Proto dan tau koneksi asli dari browser itu HTTPS —
        // tanpa ini, semua URL asset (CSS/JS/gambar) ke-generate sebagai
        // http:// walau user-nya akses lewat https://, dan browser blokir
        // itu sebagai "mixed content" (makanya CSS kelihatan nggak keload).
        $middleware->trustProxies(at: '*', headers: Request::HEADER_X_FORWARDED_FOR
            | Request::HEADER_X_FORWARDED_HOST
            | Request::HEADER_X_FORWARDED_PORT
            | Request::HEADER_X_FORWARDED_PROTO);
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
        $middleware->redirectUsersTo(function (Illuminate\Http\Request $request) {
            // This site is admin-only (no customer/nasabah accounts) — any
            // non-admin user is sent home instead of a nonexistent dashboard.
            return $request->user()?->hasRole('admin') ? '/admin' : '/';
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
