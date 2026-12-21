<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.repeater :page="$page" :section-key="$sectionKey" name="items" label="Pertanyaan" :items="$content['items'] ?? []" item-view="admin.pages.faq-legal.items.question" add-label="Tambah pertanyaan" />
