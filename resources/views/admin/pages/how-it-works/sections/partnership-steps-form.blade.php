<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.repeater :page="$page" :section-key="$sectionKey" name="items" label="Langkah kemitraan" :items="$content['items'] ?? []" item-view="admin.pages.how-it-works.items.step" add-label="Tambah langkah" />
