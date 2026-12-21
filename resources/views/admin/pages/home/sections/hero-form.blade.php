<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.text-field name="title_highlight" label="Lanjutan judul berwarna oranye" :value="$content['title_highlight'] ?? null" :max="60" />
<x-admin::cms.text-field name="eyebrow_mobile" label="Teks kecil di atas judul (versi HP)" :value="$content['eyebrow_mobile'] ?? null" :max="60" helper="Opsional. Kosong = sama dengan versi desktop." />
<x-admin::cms.text-field name="subtitle_mobile" label="Sub-judul singkat (versi HP)" :value="$content['subtitle_mobile'] ?? null" :max="200" :rows="2" helper="Opsional. Kosong = sama dengan versi desktop." />

<x-admin::cms.cta-fields name="primary_cta" heading="Tombol utama" :cta="$content['primary_cta'] ?? []" />
<x-admin::cms.cta-fields name="secondary_cta" heading="Tombol kedua" :cta="$content['secondary_cta'] ?? []" />

<x-admin::cms.image-fields name="image_left" label="Gambar kiri" :image="$content['image_left'] ?? []" :media-items="$mediaItems" />
<x-admin::cms.image-fields name="image_center" label="Gambar tengah (paling besar)" :image="$content['image_center'] ?? []" :media-items="$mediaItems" />
<x-admin::cms.image-fields name="image_right" label="Gambar kanan (tidak tampil di HP)" :image="$content['image_right'] ?? []" :media-items="$mediaItems" />

<x-admin::cms.text-field name="note" label="Keterangan gambar" :value="$content['note'] ?? null" required helper="Wajib ada: menjelaskan bahwa gambar adalah ilustrasi." />
