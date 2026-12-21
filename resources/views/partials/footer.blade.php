@php
    $brandName = $siteSettings['brand.name'] ?? 'ANTARAYA';
    $footerTagline = $siteSettings['footer.tagline'] ?? null;
    $logoOnDarkSrc = $siteLogoOnDarkUrl ?? (file_exists(public_path('assets/images/brand/logo-on-dark.png'))
        ? asset_v('assets/images/brand/logo-on-dark.png')
        : null);

    $footerDescription = $siteSettings['footer.description'] ?? null;

    $footerCopyright = $siteSettings['footer.copyright'] ?? ('© '.date('Y').' '.$brandName.'. Seluruh hak dilindungi.');

    // Kontak hanya dari Pengaturan Website — tidak ada nilai cadangan
    // hardcode. Baris yang kosong tidak ditampilkan.
    $whatsapp = $siteSettings['contact.whatsapp'] ?? null;
    $whatsappUrl = whatsapp_url('umum');

    $email = $siteSettings['contact.email'] ?? null;
    $address = $siteSettings['contact.address'] ?? null;
@endphp

<footer class="ca-footer ca-on-dark">
    <div class="ca-container ca-footer__grid">
        <div class="ca-footer__brand">
            @if ($logoOnDarkSrc)
                <img
                    src="{{ $logoOnDarkSrc }}"
                    alt="{{ $siteLogoOnDarkAlt ?? $brandName }}"
                    class="ca-footer__logo"
                    height="48"
                    loading="lazy"
                >
            @else
                {{-- Logo ANTARAYA diunggah lewat Pengaturan Website (atau public/assets/images/brand/logo-on-dark.png) --}}
                <span class="ca-footer__logo-fallback ca-card-title">{{ $brandName }}</span>
            @endif

            @if ($footerTagline)
                <p class="ca-footer__tagline">{{ $footerTagline }}</p>
            @endif
            @if ($footerDescription)
                <p class="ca-footer__summary">{{ $footerDescription }}</p>
            @endif
        </div>

        <div class="ca-footer__column">
            <h3 class="ca-footer__heading">Navigasi</h3>
            <ul class="ca-footer__links ca-list-reset">
                @foreach ([...\App\Support\PublicNavigation::items('main'), ...\App\Support\PublicNavigation::items('legal')] as $item)
                    <li><a href="{{ $item['url'] }}" class="ca-footer__link">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </div>

        @if ($whatsappUrl || $email || $address)
        <div class="ca-footer__column ca-footer__contact">
            <h3 class="ca-footer__heading">Kontak</h3>
            <ul class="ca-footer__links ca-list-reset">
                @if ($whatsappUrl)
                    <li class="ca-footer__contact-item">
                        <x-brand-icon name="whatsapp" class="ca-footer__contact-icon" />
                        <span>WhatsApp: <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" data-wa-source="global.footer" class="ca-footer__link">{{ $whatsapp }}</a></span>
                    </li>
                @endif
                @if ($email)
                    <li class="ca-footer__contact-item">
                        <x-icon name="mail" class="ca-footer__contact-icon" />
                        <span>Email: <a href="mailto:{{ $email }}" class="ca-footer__link">{{ $email }}</a></span>
                    </li>
                @endif
                @if ($address)
                    <li class="ca-footer__contact-item">
                        <x-icon name="map-pin" class="ca-footer__contact-icon" />
                        <span>{{ $address }}</span>
                    </li>
                @endif
            </ul>
        </div>
        @endif
    </div>

    <div class="ca-footer__bottom">
        <div class="ca-container ca-footer__bottom-inner">
            <p class="ca-footer__copyright">{{ $footerCopyright }}</p>
            <p class="ca-footer__notice">Informasi legalitas dan kontak mengikuti ketentuan resmi perusahaan.</p>
        </div>
    </div>
</footer>
