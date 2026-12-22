<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.seo-meta')

    {{-- Font dimuat paling awal (preload + @font-face) --}}
    @include('partials.fonts')

    {{-- Preload gambar penting di atas lipatan (mis. motor di hero Beranda) --}}
    @stack('preload')

    {{-- Urutan wajib: reset > variables > typography > utilities > global > layouts > components > page-specific.
         Semua aset lokal memakai asset_v() (penanda versi ?v={filemtime}). --}}
    <link rel="stylesheet" href="{{ asset_v('assets/css/base/reset.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/base/variables.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/base/typography.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/base/utilities.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/base/global.css') }}">

    <link rel="stylesheet" href="{{ asset_v('assets/css/layouts/header.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/layouts/navigation.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/layouts/footer.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/layouts/page-shell.css') }}">

    <link rel="stylesheet" href="{{ asset_v('assets/css/components/buttons.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/components/section-heading.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/components/icon-box.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/components/form-field.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/components/whatsapp-button.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/components/sections.css') }}">

    {{-- Responsive enhancement — loaded last among shared styles so its
         media-query overrides win over the desktop rules above; each
         page additionally pushes its own section CSS after this via
         @stack('styles'). --}}
    <link rel="stylesheet" href="{{ asset_v('assets/css/responsive/global-mobile.css') }}">

    @if ($previewMode ?? false)
        <link rel="stylesheet" href="{{ asset_v('assets/admin/css/admin-preview-banner.css') }}">
    @endif

    @stack('styles')

    @include('partials.analytics')
</head>
<body class="@yield('body-class', 'ca-page')">
    <a href="#main-content" class="ca-skip-link">Lewati ke konten utama</a>

    @if ($previewMode ?? false)
        <div class="ca-preview-banner ca-on-dark" role="status">
            <div class="ca-preview-banner__inner">
                <span class="ca-preview-banner__label">
                    <x-icon name="eye" />
                    Mode Preview Draft
                </span>
                <p class="ca-preview-banner__description">
                    Halaman ini hanya dapat dilihat oleh administrator dan belum dipublikasikan.
                </p>
                <div class="ca-preview-banner__actions">
                    <a href="{{ $previewEditorUrl }}" class="ca-preview-banner__link">Kembali ke Editor</a>
                    @if ($previewPublishedUrl)
                        <a href="{{ $previewPublishedUrl }}" class="ca-preview-banner__link" target="_blank" rel="noopener noreferrer">Buka Versi Published</a>
                    @endif
                </div>

                @if ($previewSeoTarget ?? null)
                    <div class="ca-preview-banner__seo">
                        <span class="ca-preview-banner__seo-label">SEO Target Setelah Publish:</span>
                        <span>Judul: {{ $previewSeoTarget['meta_title'] ?? '(memakai fallback)' }}</span>
                        <span>Robots: {{ $previewSeoTarget['meta_robots'] === 'noindex,nofollow' ? 'Jangan Indeks Halaman' : 'Izinkan Pengindeksan' }}</span>
                        <span>Canonical: {{ $previewSeoTarget['canonical_url'] ?? '(otomatis dari route)' }}</span>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="ca-site">
        @include('partials.header')

        <main id="main-content" class="ca-main">
            @yield('content')
        </main>

        @include('partials.footer')
        @include('partials.whatsapp-button')
    </div>

    <script src="{{ asset_v('assets/js/global/header-scroll.js') }}" defer></script>
    <script src="{{ asset_v('assets/js/global/mobile-navigation.js') }}" defer></script>

    @stack('scripts')
</body>
</html>
