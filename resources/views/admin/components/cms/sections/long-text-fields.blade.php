{{-- Form berulang: halaman teks panjang. Aturan: PageSectionRequest::longTextRules(). --}}
@props(['content'])

<x-admin::cms.text-field name="title" label="Judul halaman" :value="$content['title'] ?? null" required />
<x-admin::cms.text-field name="subtitle" label="Sub-judul" :value="$content['subtitle'] ?? null" :max="500" :rows="2" />
<x-admin::cms.text-field name="body" label="Isi" :value="$content['body'] ?? null" :max="20000" :rows="24" required helper="Format: ## untuk judul bagian (masuk daftar isi), ### untuk sub-judul, - untuk daftar, **teks** untuk tebal. Pisahkan paragraf dengan baris kosong." />
