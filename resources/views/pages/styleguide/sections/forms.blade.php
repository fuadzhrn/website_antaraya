<section id="forms" class="ca-section ca-styleguide-section">
    <div class="ca-container ca-container-narrow">
        <x-section-heading
            eyebrow="Form"
            title="Input, pilihan, dan pesan error"
            description="Border input navy-600 (batas kontrol terlihat jelas), focus ring navy-900, error memakai warna error."
        />

        {{-- Contoh tampilan saja: tidak ada action, tidak pernah dikirim. --}}
        <form class="ca-styleguide-form" action="#forms" novalidate>
            <x-form-field
                label="Nama lengkap"
                name="sg_name"
                placeholder="Contoh: Budi Santoso"
                required
                help="Sesuai KTP."
            />

            <x-form-field
                label="Email"
                name="sg_email"
                type="email"
                value="budi@"
                required
                error="Format email tidak valid."
            />

            <x-form-field
                label="Skema yang diminati"
                name="sg_scheme"
                type="select"
                :options="['' => 'Pilih skema', 'konsep-1' => 'Konsep 1 — Armada Baru', 'konsep-2' => 'Konsep 2 — Kendaraan Milik Sendiri']"
            />

            <x-form-field
                label="Catatan"
                name="sg_note"
                type="textarea"
                placeholder="Tulis pertanyaan Anda"
            />

            <x-form-field
                label="Saya menyetujui Kebijakan Privasi."
                name="sg_consent"
                type="checkbox"
                required
                error="Persetujuan wajib dicentang."
            />

            <x-form-field
                label="Input nonaktif"
                name="sg_disabled"
                value="Tidak dapat diubah"
                disabled
            />

            <x-button type="button" variant="primary">Kirim (contoh)</x-button>
        </form>
    </div>
</section>
