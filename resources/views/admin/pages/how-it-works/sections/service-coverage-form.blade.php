<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.repeater :page="$page" :section-key="$sectionKey" name="items" label="Layanan" :items="$content['items'] ?? []" item-view="admin.pages.how-it-works.items.service" add-label="Tambah layanan" :media-items="$mediaItems" />
<x-admin::cms.text-field name="transparency_title" label="Judul kartu transparansi" :value="$content['transparency_title'] ?? null" :max="80" required />
<x-admin::cms.text-field name="transparency_text" label="Isi kartu transparansi" :value="$content['transparency_text'] ?? null" :max="300" :rows="3" required />
