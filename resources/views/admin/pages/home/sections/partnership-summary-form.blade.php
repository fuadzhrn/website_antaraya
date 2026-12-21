<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.image-fields name="image" label="Gambar di samping kartu" :image="$content['image'] ?? []" :media-items="$mediaItems" />
<p class="ca-admin-field__helper">Nilainya diambil otomatis dari Pengaturan Website. Di sini hanya labelnya.</p>
<x-admin::cms.text-field name="fee_label" label="Label biaya kemitraan" :value="$content['fee_label'] ?? null" :max="60" required />
<x-admin::cms.text-field name="down_payment_label" label="Label DP" :value="$content['down_payment_label'] ?? null" :max="60" required />
<x-admin::cms.text-field name="term_label" label="Label masa kemitraan" :value="$content['term_label'] ?? null" :max="60" required />
<x-admin::cms.text-field name="quota_label" label="Label kuota" :value="$content['quota_label'] ?? null" :max="60" required />
<x-admin::cms.cta-fields name="cta" heading="Tombol" :cta="$content['cta'] ?? []" />
