<?php

namespace App\Http\Middleware;

use App\Services\SettingsService;
use App\Support\Csp;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Header keamanan untuk SEMUA respons web (publik + admin), dipasang global
 * di bootstrap/app.php. Menggantikan SetAdminSecurityHeaders (Tahap 7).
 *
 * CSP memakai nonce per request (Csp::nonce()) untuk tag <script> inline;
 * domain GA4/Meta Pixel hanya diizinkan bila ID-nya terisi di settings.
 * style-src memakai 'unsafe-inline' karena beberapa ukuran dihitung dari
 * data saat render (lebar maksimal gambar dari ukuran file Media, lebar
 * batang diagram pembagian setoran dari persentase settings).
 */
class SetSecurityHeaders
{
    private const GA4 = [
        'script' => ['https://www.googletagmanager.com'],
        'img' => ['https://www.googletagmanager.com', 'https://*.google-analytics.com'],
        'connect' => ['https://www.googletagmanager.com', 'https://*.google-analytics.com', 'https://*.analytics.google.com'],
    ];

    private const META_PIXEL = [
        'script' => ['https://connect.facebook.net'],
        'img' => ['https://www.facebook.com'],
        'connect' => ['https://www.facebook.com', 'https://connect.facebook.net'],
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // Dibuat sebelum view dirender agar csp_nonce() di view memakai nilai yang sama.
        $nonce = Csp::nonce();

        $response = $next($request);

        $headers = $response->headers;
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('X-Frame-Options', 'DENY');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $headers->set('Content-Security-Policy', $this->policy($nonce));

        if (app()->environment('production') && $request->isSecure()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        if ($request->is('admin', 'admin/*')) {
            $headers->set('Cache-Control', 'no-store, no-cache, must-revalidate');
        }

        // Server staging tidak boleh terindeks mesin pencari (semua respons,
        // termasuk sitemap, robots.txt, dan file non-HTML lewat Laravel).
        if (app()->environment('staging')) {
            $headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }

    private function policy(string $nonce): string
    {
        $script = ["'self'", "'nonce-{$nonce}'"];
        $img = ["'self'", 'data:'];
        $connect = ["'self'"];

        foreach ($this->analyticsSources() as $sources) {
            $script = [...$script, ...$sources['script']];
            $img = [...$img, ...$sources['img']];
            $connect = [...$connect, ...$sources['connect']];
        }

        $directives = [
            'default-src' => ["'self'"],
            'script-src' => $script,
            'style-src' => ["'self'", "'unsafe-inline'"],
            'img-src' => $img,
            'connect-src' => $connect,
            'font-src' => ["'self'"],
            'object-src' => ["'none'"],
            'frame-ancestors' => ["'none'"],
            'form-action' => ["'self'"],
            'base-uri' => ["'self'"],
        ];

        return implode('; ', array_map(
            fn (string $name, array $values) => $name.' '.implode(' ', array_unique($values)),
            array_keys($directives),
            $directives,
        ));
    }

    /** @return list<array{script: list<string>, img: list<string>, connect: list<string>}> */
    private function analyticsSources(): array
    {
        try {
            $settings = app(SettingsService::class);
            $sources = [];

            if ($settings->get('analytics.ga4_measurement_id')) {
                $sources[] = self::GA4;
            }

            if ($settings->get('analytics.meta_pixel_id')) {
                $sources[] = self::META_PIXEL;
            }

            return $sources;
        } catch (Throwable) {
            // Database tidak tersedia (mis. halaman 500/503): tanpa domain analytics.
            return [];
        }
    }
}
