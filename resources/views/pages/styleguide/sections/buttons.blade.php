<section id="buttons" class="ca-section ca-styleguide-section">
    <div class="ca-container">
        <x-section-heading
            eyebrow="Tombol"
            title="Empat varian tombol"
            description="Radius 10px, tinggi minimal 44px, Plus Jakarta Sans 600. Tekan Tab untuk melihat focus ring (navy-900 di latar putih, putih di latar navy)."
        />

        <div class="ca-button-demo">
            <p class="ca-button-demo__label">Latar putih — primary, secondary, link</p>
            <div class="ca-cluster">
                <x-button href="#buttons" variant="primary" icon="calculator">Hitung Simulasi</x-button>
                <x-button href="#buttons" variant="secondary">Pelajari Skema</x-button>
                <x-button href="#buttons" variant="link" icon="arrow-right" icon-position="right">Lihat detail</x-button>
                <x-button variant="primary" disabled>Nonaktif</x-button>
            </div>

            <p class="ca-button-demo__label">Ukuran — sm, md, lg</p>
            <div class="ca-cluster">
                <x-button variant="primary" size="sm">Kecil</x-button>
                <x-button variant="primary" size="md">Sedang</x-button>
                <x-button variant="primary" size="lg">Besar</x-button>
            </div>
        </div>

        <div class="ca-button-demo ca-button-demo--dark ca-bg-navy ca-on-dark">
            <p class="ca-button-demo__label">Latar navy — primary, secondary-on-dark</p>
            <div class="ca-cluster">
                <x-button href="#buttons" variant="primary" icon="calculator">Hitung Simulasi</x-button>
                <x-button href="#buttons" variant="secondary-on-dark">
                    <x-brand-icon name="whatsapp" class="ca-btn__icon" />
                    Konsultasi via WhatsApp
                </x-button>
            </div>
            <p class="ca-button-demo__note">
                <code>secondary</code> (latar putih) dan <code>link</code> (blue-logo) tidak dipakai di atas navy karena
                kontrasnya tidak memadai.
            </p>
        </div>
    </div>
</section>
