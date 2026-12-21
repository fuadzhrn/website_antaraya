<x-admin::cms.text-field name="draft_note" label="Catatan draf" :value="$content['draft_note'] ?? null" :max="300" :rows="2" helper="Hanya tampil di preview admin. Kosongkan setelah isi halaman disetujui." />
<x-admin::cms.sections.long-text-fields :content="$content" />
<x-admin::cms.text-field name="analytics_body" label="Bagian cookie & analytics" :value="$content['analytics_body'] ?? null" :max="5000" :rows="8" helper="Hanya tampil bila ID analytics di Pengaturan Website terisi." />
<x-admin::cms.text-field name="contact_body" label="Pengantar kontak" :value="$content['contact_body'] ?? null" :max="2000" :rows="4" helper="Nama perusahaan, alamat, email, dan WhatsApp di bawahnya diambil dari Pengaturan Website." />
