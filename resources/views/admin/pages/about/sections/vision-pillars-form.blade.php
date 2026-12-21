<x-admin::cms.text-field name="eyebrow" label="Teks kecil di atas judul" :value="$content['eyebrow'] ?? null" :max="80" />
<x-admin::cms.text-field name="title" label="Judul" :value="$content['title'] ?? null" required />
<x-admin::cms.text-field name="vision" label="Visi ekosistem" :value="$content['vision'] ?? null" :max="500" :rows="4" required />
<x-admin::cms.repeater :page="$page" :section-key="$sectionKey" name="items" label="Pilar utama" :items="$content['items'] ?? []" item-view="admin.pages.home.items.advantage" add-label="Tambah pilar" />
