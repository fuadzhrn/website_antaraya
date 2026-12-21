<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.image-fields name="image" label="Gambar di samping tabel" :image="$content['image'] ?? []" :media-items="$mediaItems" />
<x-admin::cms.text-field name="petrol_label" label="Judul kolom motor bensin" :value="$content['petrol_label'] ?? null" :max="60" required />
<x-admin::cms.text-field name="electric_label" label="Judul kolom motor listrik" :value="$content['electric_label'] ?? null" :max="60" required />
<x-admin::cms.repeater :page="$page" :section-key="$sectionKey" name="rows" label="Aspek perbandingan" :items="$content['rows'] ?? []" item-view="admin.pages.home.items.comparison" add-label="Tambah aspek" />
<x-admin::cms.text-field name="note" label="Catatan di bawah tabel" :value="$content['note'] ?? null" :max="300" :rows="2" helper="Gunakan untuk menjelaskan bahwa angka biaya adalah estimasi." />
