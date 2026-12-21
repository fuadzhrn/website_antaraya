<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.repeater :page="$page" :section-key="$sectionKey" name="items" label="Pihak dalam ekosistem" :items="$content['items'] ?? []" item-view="admin.pages.home.items.advantage" add-label="Tambah pihak" />
