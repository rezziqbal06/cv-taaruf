<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Apply HTTP security headers, Content-Security-Policy, and privacy headers.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(16));
        Vite::useCspNonce($nonce);

        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $response->headers->set('Content-Security-Policy', $this->buildContentSecurityPolicy($request, $nonce));

        if ($request->routeIs('cv.*')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
        }

        return $response;
    }

    private function buildContentSecurityPolicy(Request $request, string $nonce): string
    {
        if (app()->environment('local') && Vite::isRunningHot()) {
            $hotUrl = trim((string) @file_get_contents(public_path('hot')));
            $viteOrigin = $hotUrl !== '' ? $hotUrl : 'http://localhost:5173';
            $wsOrigin = preg_replace('/^http/', 'ws', $viteOrigin) ?? 'ws://localhost:5173';

            $directives = [
                "default-src 'self'",
                "script-src 'self' 'nonce-{$nonce}' {$viteOrigin}",
                "style-src 'self' 'nonce-{$nonce}' 'unsafe-inline' {$viteOrigin} https://fonts.bunny.net",
                "img-src 'self' data: blob: {$viteOrigin}",
                "font-src 'self' data: {$viteOrigin} https://fonts.bunny.net",
                "connect-src 'self' {$viteOrigin} {$wsOrigin}",
                "object-src 'none'",
                "base-uri 'self'",
                "form-action 'self'",
                "frame-ancestors 'none'",
            ];

            return implode('; ', $directives);
        }

        $directives = [
            "default-src 'self'",
            "script-src 'self' 'nonce-{$nonce}'",
            "style-src 'self' 'nonce-{$nonce}'",
            "img-src 'self' data: blob:",
            "font-src 'self' data:",
            "connect-src 'self'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
        ];

        if ($request->isSecure()) {
            $directives[] = 'upgrade-insecure-requests';
        }

        return implode('; ', $directives);
    }
}
