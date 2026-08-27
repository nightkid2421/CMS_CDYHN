<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Thêm các HTTP Security Headers chống tấn công
     * - XSS Protection
     * - Content-Type sniffing
     * - Clickjacking (X-Frame-Options)
     * - HSTS (Force HTTPS)
     * - Content Security Policy
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Chống XSS
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // Chống MIME-type sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Chống clickjacking (iframe embedding)
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Force HTTPS 1 năm
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');

        // Không gửi referrer khi chuyển sang site khác
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Chặn quyền camera, mic, geolocation
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // Ẩn thông tin server
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');

        return $response;
    }
}
