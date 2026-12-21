<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.repeater :page="$page" :section-key="$sectionKey" name="items" label="Keunggulan" :items="$content['items'] ?? []" item-view="admin.pages.home.items.advantage" add-label="Tambah keunggulan" />
<x-admin::cms.text-field name="note" label="Catatan estimasi" :value="$content['note'] ?? null" :max="300" :rows="2" />
