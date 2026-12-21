<p class="ca-admin-field__helper">Tampilkan section ini hanya setelah izin pemakaian logo dikonfirmasi. Item tanpa logo tampil sebagai teks nama.</p>
<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.text-field name="apps_label" label="Judul baris aplikator" :value="$content['apps_label'] ?? null" :max="60" required />
<x-admin::cms.repeater :page="$page" :section-key="$sectionKey" name="apps" label="Aplikator" :items="$content['apps'] ?? []" item-view="admin.pages.home.items.logo" add-label="Tambah aplikator" :media-items="$mediaItems" />
<x-admin::cms.text-field name="brands_label" label="Judul baris merek motor" :value="$content['brands_label'] ?? null" :max="60" required />
<x-admin::cms.repeater :page="$page" :section-key="$sectionKey" name="brands" label="Merek motor" :items="$content['brands'] ?? []" item-view="admin.pages.home.items.logo" add-label="Tambah merek" :media-items="$mediaItems" />
