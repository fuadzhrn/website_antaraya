{{-- Nomor WhatsApp resmi ($siteWhatsappUrl, dari SiteSettingsComposer) —
     tombol disembunyikan sepenuhnya selama admin belum mengisi nomor
     asli lewat Pengaturan Website, bukan diarahkan ke tujuan pengganti. --}}
@if ($siteWhatsappUrl ?? null)
    <a
        href="{{ $siteWhatsappUrl }}"
        target="_blank"
        rel="noopener noreferrer"
        class="ca-whatsapp-button"
        aria-label="Konsultasi melalui WhatsApp"
        title="Konsultasi Sekarang"
    >
        <x-brand-icon name="whatsapp" size="24" class="ca-whatsapp-button__icon" />
    </a>
@endif
