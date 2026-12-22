{{--
    Kerangka halaman error 500 & 503. Sengaja TIDAK memakai layouts.app:
    tanpa site settings, view composer, atau query database apa pun, agar
    tetap tampil saat database bermasalah atau situs sedang maintenance.
    Karena itu nama brand dan logo di sini statis. Gaya sama dengan 404.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | ANTARAYA</title>
    <meta name="robots" content="noindex, nofollow">
    {{-- navy-900 --}}
    <meta name="theme-color" content="#171F4D">
    <link rel="icon" href="{{ asset_v('favicon.ico') }}" sizes="any">

    <link rel="stylesheet" href="{{ asset_v('assets/css/base/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/base/reset.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/base/variables.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/base/typography.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/base/utilities.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/base/global.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/layouts/page-shell.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/components/buttons.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/components/sections.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/responsive/global-mobile.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/errors/404.css') }}">
</head>
<body class="ca-page ca-page--error">
    <header class="ca-error-brand">
        <div class="ca-container">
            <a href="{{ url('/') }}" aria-label="ANTARAYA — Beranda">
                <img src="{{ asset_v('assets/images/brand/logo-horizontal.png') }}" alt="ANTARAYA" width="1300" height="683" class="ca-error-brand__logo">
            </a>
        </div>
    </header>

    <main id="main-content" class="ca-main">
        <section class="ca-section">
            <div class="ca-container ca-not-found">
                <figure class="ca-illustration" style="max-width: 400px">
                    <img
                        src="{{ asset_v('assets/images/errors/404-salah-belok.webp') }}"
                        alt="Motor listrik mainan berhenti di persimpangan jalan dengan papan penunjuk arah kosong"
                        width="800"
                        height="800"
                        fetchpriority="high"
                    >
                </figure>

                <div>
                    <p class="ca-eyebrow">@yield('eyebrow')</p>
                    <h1>@yield('heading')</h1>
                    <p>@yield('message')</p>
                    <div class="ca-not-found__actions">
                        <a href="{{ url('/') }}" class="ca-btn ca-btn--primary ca-btn--md">Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
