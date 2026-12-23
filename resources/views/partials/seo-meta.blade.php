@php
    // $seo (title/description/robots/canonical) is set by the public page
    // controllers + ContentPreviewController via PageSeoService — every
    // other view (auth pages, error pages, etc.) simply doesn't set it, and
    // this partial falls back to the global seo.* site settings.
    $seoDefaultTitle = $siteSettings['seo.default_title'] ?? 'ANTARAYA — Kemitraan Armada Motor Listrik';
    $seoDefaultDescription = $siteSettings['seo.default_description'] ?? null;

    $pageTitle = $seo['title'] ?? null;
    $pageDescription = $seo['description'] ?? null;
    $pageCanonical = $seo['canonical'] ?? null;

    // Preview always forces noindex regardless of the page's own (Draft or
    // Published) robots value — never the Draft's target robots.
    // Server staging (uji coba) juga selalu noindex agar tidak muncul di
    // Google; header X-Robots-Tag-nya dipasang SetSecurityHeaders.
    $pageRobots = match (true) {
        (bool) ($previewMode ?? false) => 'noindex, nofollow, noarchive',
        app()->environment('staging') => 'noindex, nofollow',
        default => str_replace(',', ', ', $seo['robots'] ?? ($siteSettings['seo.default_robots'] ?? 'index,follow')),
    };

    // Favicon PNG bisa diganti admin lewat Pengaturan Website (Media
    // Library); bila kosong memakai file statis brand.
    $faviconPngSrc = $siteFaviconUrl ?? asset_v('assets/images/brand/favicon.png');

    // Gambar saat link dibagikan: pilihan admin (seo.og_image) atau bawaan.
    $ogImage = $siteOgImage ?? ['url' => asset_v('assets/images/og/og-default.jpg'), 'width' => 1200, 'height' => 630];
@endphp

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $pageTitle ?? $seoDefaultTitle }}</title>
@if ($pageDescription ?? $seoDefaultDescription)
    <meta name="description" content="{{ $pageDescription ?? $seoDefaultDescription }}">
@endif
<meta name="robots" content="{{ $pageRobots }}">
{{-- navy-900 — satu-satunya hex di view (meta tidak bisa membaca token CSS) --}}
<meta name="theme-color" content="#171F4D">

<meta property="og:image" content="{{ $ogImage['url'] }}">
@if ($ogImage['width'] && $ogImage['height'])
    <meta property="og:image:width" content="{{ $ogImage['width'] }}">
    <meta property="og:image:height" content="{{ $ogImage['height'] }}">
@endif
<meta name="twitter:card" content="summary_large_image">

<link rel="canonical" href="{{ $pageCanonical ?? \App\Services\PageSeoService::absoluteUrl(request()->path()) }}">

{{-- JSON-LD dari StructuredDataService (PageController). JSON_HEX_TAG
     mencegah teks konten menutup tag <script>. --}}
@foreach ($structuredData ?? [] as $schema)
    <script type="application/ld+json" nonce="{{ csp_nonce() }}">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endforeach

<link rel="icon" href="{{ asset_v('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="512x512" href="{{ $faviconPngSrc }}">
<link rel="apple-touch-icon" href="{{ asset_v('assets/images/brand/apple-touch-icon.png') }}">
