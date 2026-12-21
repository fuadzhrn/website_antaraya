@php
    // Semua ikon yang sudah disalin oleh `npm run assets:copy`.
    $lucideIcons = collect(glob(public_path('assets/icons/lucide/*.svg')) ?: [])
        ->map(fn ($path) => basename($path, '.svg'))
        ->sort()
        ->values();

    $brandIcons = collect(glob(public_path('assets/icons/brands/*.svg')) ?: [])
        ->map(fn ($path) => basename($path, '.svg'))
        ->sort()
        ->values();
@endphp

<section id="icons" class="ca-section ca-styleguide-section ca-bg-alt">
    <div class="ca-container">
        <x-section-heading
            eyebrow="Ikon"
            title="Lucide (inline SVG) & logo merek"
            description="Komponen x-icon menyisipkan SVG inline tanpa JavaScript — stroke 1,75, ukuran 20px (inline) atau 24px (chip)."
        />

        <h2 class="ca-styleguide-section__title ca-card-title">Dua gaya chip ikon</h2>
        <div class="ca-icon-demo-grid">
            <x-icon-box
                variant="advantage"
                icon="hand-coins"
                title="Chip keunggulan"
                description="Latar orange-50, border orange-100, ikon orange-700."
            />
            <x-icon-box
                variant="info"
                icon="shield-check"
                title="Chip informasi"
                description="Latar navy-50, border navy-100, ikon navy-900."
            />
        </div>

        <h2 class="ca-styleguide-section__title ca-card-title">Ikon Lucide tersedia ({{ $lucideIcons->count() }})</h2>
        <ul class="ca-icon-list ca-list-reset">
            @foreach ($lucideIcons as $iconName)
                <li class="ca-icon-list__item">
                    <x-icon :name="$iconName" size="24" />
                    <span class="ca-icon-list__name">{{ $iconName }}</span>
                </li>
            @endforeach
        </ul>

        <h2 class="ca-styleguide-section__title ca-card-title">Logo merek — Simple Icons, CC0 ({{ $brandIcons->count() }})</h2>
        <ul class="ca-icon-list ca-list-reset">
            @foreach ($brandIcons as $brandName)
                <li class="ca-icon-list__item">
                    <x-brand-icon :name="$brandName" size="24" />
                    <span class="ca-icon-list__name">{{ $brandName }}</span>
                </li>
            @endforeach
        </ul>

        <p class="ca-body-sm ca-mt-4">
            Tombol WhatsApp melayang (<code>partials/whatsapp-button</code>) memakai
            <code>&lt;x-brand-icon name="whatsapp" /&gt;</code> dan baru tampil setelah nomor diisi di Pengaturan Website.
        </p>
    </div>
</section>
