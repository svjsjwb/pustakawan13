<?php

namespace App\\Http\\Middleware;

use Closure;
use Illuminate\\Http\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class SecurityHeaders
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        // Generate nonce unik untuk setiap request.
        $nonce = base64_encode(random_bytes(16));

        // Bagikan nonce agar dapat digunakan oleh seluruh Blade.
        view()->share('cspNonce', $nonce);

        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // X-XSS-Protection sudah usang dan tidak digunakan browser modern.
        // CSP menjadi mekanisme kontrol sumber konten.

        $response->headers->set(
            'Referrer-Policy',
            'strict-origin-when-cross-origin'
        );
        $response->headers->set(
            'Permissions-Policy',
            'camera=(), microphone=(), geolocation=()'
        );

        if ($request->isSecure()) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        // CSP enforced lama tetap dipertahankan agar tidak mengubah
        // perilaku inline script/style yang masih digunakan halaman.
        // Directive yang tidak memiliki fallback ditetapkan secara eksplisit.
        if (!$response->headers->has('Content-Security-Policy')) {
            $response->headers->set(
                'Content-Security-Policy',
                "default-src 'self' 'unsafe-inline' 'unsafe-eval' data: blob: https:; " .
                "img-src 'self' data: blob: https:; " .
                "font-src 'self' https: data:; " .
                "object-src 'none'; " .
                "frame-ancestors 'self'; " .
                "base-uri 'self'; " .
                "form-action 'self';"
            );
        }

        // CSP ketat tetap dalam mode Report-Only selama inventaris inline
        // handler/style dan CDN belum selesai. Tidak memblokir fitur aktif.
        $reportOnlyCsp = implode('; ', [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'self'",
            "form-action 'self'",
            "script-src 'self' 'nonce-{$nonce}' https://challenges.cloudflare.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://npmcdn.com",
            "script-src-attr 'none'",
            "style-src 'self' 'nonce-{$nonce}' https://fonts.googleapis.com https://cdn.jsdelivr.net",
            "style-src-attr 'none'",
            "img-src 'self' data: blob: https:",
            "font-src 'self' data: https://fonts.gstatic.com https://cdn.jsdelivr.net",
            "connect-src 'self' https: wss:",
            "frame-src https://challenges.cloudflare.com",
        ]);

        $response->headers->set(
            'Content-Security-Policy-Report-Only',
            $reportOnlyCsp
        );

        return $response;
    }
}
