@php
    $brandName = $siteSettings['brand.name'] ?? 'ANTARAYA';
    $brandTagline = $siteSettings['brand.tagline'] ?? 'Jalur Mitra Dapat Armada';
    $brandMark = mb_strtoupper(mb_substr($brandName, 0, 1));

    // Logo bisa diganti admin lewat Pengaturan Website (Media Library);
    // bila kosong memakai file statis brand (latar putih).
    $logoHorizontalSrc = $siteLogoHorizontalUrl ?? (file_exists(public_path('assets/images/brand/logo-horizontal.png'))
        ? asset_v('assets/images/brand/logo-horizontal.png')
        : null);
@endphp

<header class="ca-header" data-header>
    <div class="ca-container ca-header__inner">
        <a href="{{ route('home') }}" class="ca-header__brand" aria-label="{{ $brandName }} — Beranda">
            @if ($logoHorizontalSrc)
                <img
                    src="{{ $logoHorizontalSrc }}"
                    alt="{{ $siteLogoHorizontalAlt ?? $brandName }}"
                    class="ca-header__logo-image"
                    height="48"
                >
            @else
                <span class="ca-header__logo-fallback">
                    <span class="ca-header__logo-fallback-mark">{{ $brandMark }}</span>
                    <span class="ca-header__logo-fallback-text">
                        <span class="ca-header__logo-fallback-name">{{ $brandName }}</span>
                        <span class="ca-header__logo-fallback-tagline">{{ $brandTagline }}</span>
                    </span>
                </span>
            @endif
        </a>

        <button
            type="button"
            class="ca-header__menu-toggle"
            data-mobile-menu-toggle
            data-label-open="Buka menu navigasi"
            data-label-close="Tutup menu navigasi"
            aria-expanded="false"
            aria-controls="ca-mobile-nav-panel"
            aria-label="Buka menu navigasi"
        >
            <x-icon name="menu" size="24" class="ca-header__menu-icon ca-header__menu-icon--open" />
            <x-icon name="x" size="24" class="ca-header__menu-icon ca-header__menu-icon--close" />
        </button>

        <div class="ca-header__nav-panel" id="ca-mobile-nav-panel" data-mobile-nav-panel>
            @include('partials.desktop-navigation')

            <x-whatsapp-button audience="mitra" source="global.header" class="ca-header__cta">Konsultasi Gratis</x-whatsapp-button>
        </div>
    </div>
</header>

<div class="ca-header__overlay" data-mobile-nav-overlay aria-hidden="true"></div>
