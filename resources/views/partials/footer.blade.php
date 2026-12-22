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
    $poolAddress = $siteSettings['contact.pool_address'] ?? null;
    $website = $siteSettings['contact.website'] ?? null;

    $socials = array_filter([
        'instagram' => $siteSettings['social.instagram'] ?? null,
        'facebook' => $siteSettings['social.facebook'] ?? null,
        'youtube' => $siteSettings['social.youtube'] ?? null,
    ]);
@endphp

<footer class="ca-footer ca-on-dark">
    <div class="ca-container ca-footer__grid">
        <div class="ca-footer__brand">
            @if ($logoOnDarkSrc)
                <img
                    src="{{ $logoOnDarkSrc }}"
                    alt="{{ $siteLogoOnDarkAlt ?? $brandName }}"
                    class="ca-footer__logo"
                    height="56"
                    loading="lazy"
                >
            @else
                {{-- Logo ANTARAYA diunggah lewat Pengaturan Website (atau public/assets/images/brand/logo-on-dark.png) --}}
                <span class="ca-footer__logo-fallback ca-card-title">{{ $brandName }}</span>
            @endif

            @if ($footerTagline)
                <p class="ca-footer__tagline">{{ $footerTagline }}</p>
            @endif
            @if ($siteSettings['footer.company'] ?? null)
                <p class="ca-footer__summary">{{ $siteSettings['footer.company'] }}</p>
            @endif
            @if ($footerDescription)
                <p class="ca-footer__summary">{{ $footerDescription }}</p>
            @endif
            @if ($socials)
                <ul class="ca-footer__socials ca-list-reset">
                    @foreach ($socials as $network => $url)
                        <li><a href="{{ $url }}" target="_blank" rel="noopener" class="ca-footer__social"><x-brand-icon :name="$network" size="24" :label="ucfirst($network)" /></a></li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="ca-footer__column">
            <h3 class="ca-footer__heading">Navigasi</h3>
            <ul class="ca-footer__links ca-footer__links--split ca-list-reset">
                @foreach (\App\Support\PublicNavigation::items('main') as $item)
                    <li><a href="{{ $item['url'] }}" class="ca-footer__link">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </div>

        <div class="ca-footer__column">
            <h3 class="ca-footer__heading">Informasi</h3>
            <ul class="ca-footer__links ca-list-reset">
                @foreach (\App\Support\PublicNavigation::items('legal') as $item)
                    <li><a href="{{ $item['url'] }}" class="ca-footer__link">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </div>

        @if ($whatsappUrl || $email || $address || $poolAddress || $website)
        <div class="ca-footer__column ca-footer__contact">
            <h3 class="ca-footer__heading">Kontak</h3>
            <ul class="ca-footer__links ca-list-reset">
                @if ($whatsappUrl)
                    <li class="ca-footer__contact-item">
                        <x-brand-icon name="whatsapp" class="ca-footer__contact-icon" />
                        <span>WhatsApp / Telepon: <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" data-wa-source="global.footer" data-wa-audience="umum" class="ca-footer__link">{{ $whatsapp }}</a></span>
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
                        <span>Kantor: {{ $address }}</span>
                    </li>
                @endif
                @if ($poolAddress)
                    <li class="ca-footer__contact-item">
                        <x-icon name="battery-charging" class="ca-footer__contact-icon" />
                        <span>Pool / Hub Baterai: {{ $poolAddress }}</span>
                    </li>
                @endif
                @if ($website)
                    <li class="ca-footer__contact-item">
                        <x-icon name="external-link" class="ca-footer__contact-icon" />
                        <span>Website: <a href="{{ $website }}" class="ca-footer__link">{{ preg_replace('#^https?://#', '', $website) }}</a></span>
                    </li>
                @endif
            </ul>
        </div>
        @endif
    </div>

    <div class="ca-footer__bottom">
        <div class="ca-container ca-footer__bottom-inner">
            <p class="ca-footer__copyright">{{ $footerCopyright }}</p>
            @if ($siteSettings['footer.disclaimer'] ?? null)
                <p class="ca-footer__notice">{{ $siteSettings['footer.disclaimer'] }}</p>
            @endif
        </div>
    </div>
</footer>
