<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.repeater :page="$page" :section-key="$sectionKey" name="items" label="Kartu keunggulan" :items="$content['items'] ?? []" item-view="admin.pages.home.items.advantage" add-label="Tambah kartu" />
