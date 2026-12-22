{{--
    Tracking GA4 / Meta Pixel (Tahap 5). Hanya dimuat bila:
    - aplikasi berjalan di production,
    - minimal satu ID di Pengaturan Website > Analytics & Tracking terisi,
    - bukan halaman admin dan bukan preview draft.
    ID dikirim sebagai data JSON; tracking.js yang memuat script pihak ketiga
    secara async. Format ID divalidasi ulang agar nilai lama yang tidak sah
    tidak pernah sampai ke halaman.
--}}
@php
    $analyticsGa4 = $siteSettings['analytics.ga4_measurement_id'] ?? null;
    $analyticsPixel = $siteSettings['analytics.meta_pixel_id'] ?? null;

    $analyticsConfig = array_filter([
        'ga4' => is_string($analyticsGa4) && preg_match('/^G-[A-Z0-9]{4,15}$/', $analyticsGa4) ? $analyticsGa4 : null,
        'metaPixel' => is_string($analyticsPixel) && preg_match('/^\d{5,20}$/', $analyticsPixel) ? $analyticsPixel : null,
    ]);

    $analyticsEnabled = $analyticsConfig !== []
        && app()->environment('production')
        && ! ($previewMode ?? false)
        && ! request()->is('admin', 'admin/*');
@endphp
@if ($analyticsEnabled)
    @isset($analyticsConfig['ga4'])
        <link rel="preconnect" href="https://www.googletagmanager.com">
    @endisset
    <script type="application/json" nonce="{{ csp_nonce() }}" id="ca-analytics-config">@json($analyticsConfig)</script>
    <script src="{{ asset_v('assets/js/global/tracking.js') }}" async></script>
@endif
