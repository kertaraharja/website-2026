<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Headers that are safe to enable unconditionally (they don't restrict what
 * the page itself may load, so they can't break Vite/Alpine/Filament).
 *
 * A Content-Security-Policy is deliberately NOT set here: a wrong policy
 * silently breaks Filament's admin JS and Vite's asset pipeline, and getting
 * it right needs to be verified in a running browser. Add one once you can
 * test it end-to-end — see the CSP note in the architecture write-up.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
