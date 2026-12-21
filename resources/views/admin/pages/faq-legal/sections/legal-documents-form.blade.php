<p class="ca-admin-field__helper">Section ini baru tampil bila diaktifkan dan berisi minimal satu dokumen. Unggah file (PDF atau gambar) lewat Media Library dulu, lalu pilih di sini. File yang dipilih bisa diunduh siapa pun.</p>
<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.text-field name="file_label" label="Label tombol file" :value="$content['file_label'] ?? null" :max="60" required />
<x-admin::cms.repeater :page="$page" :section-key="$sectionKey" name="items" label="Dokumen" :items="$content['items'] ?? []" item-view="admin.pages.faq-legal.items.document" add-label="Tambah dokumen" :media-items="\App\Models\Media::latest()->get()" />
