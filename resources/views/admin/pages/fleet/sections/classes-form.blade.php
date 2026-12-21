<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.text-field name="example_label" label="Label contoh merek" :value="$content['example_label'] ?? null" :max="60" required />
<x-admin::cms.text-field name="deposit_label" label="Label setoran" :value="$content['deposit_label'] ?? null" :max="60" required />
<x-admin::cms.repeater :page="$page" :section-key="$sectionKey" name="items" label="Kelas motor" :items="$content['items'] ?? []" item-view="admin.pages.fleet.items.class" add-label="Tambah kelas" :media-items="$mediaItems" />
<x-admin::cms.text-field name="whatsapp_label" label="Label tombol WhatsApp" :value="$content['whatsapp_label'] ?? null" :max="60" required />
<x-admin::cms.text-field name="whatsapp_message" label="Pesan WhatsApp" :value="$content['whatsapp_message'] ?? null" :max="400" :rows="3" required helper="[kelas] diganti nama kelas pada kartu yang diklik." />
