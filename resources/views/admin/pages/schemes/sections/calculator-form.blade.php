<x-admin::cms.heading-fields :content="$content" />
<p class="ca-admin-field__helper">Angka awal dan batas slider diatur di Pengaturan Website, bagian Kemitraan &amp; Simulasi.</p>
<x-admin::cms.text-field name="days_note" label="Keterangan hari operasional" :value="$content['days_note'] ?? null" />
<x-admin::cms.text-field name="disclaimer" label="Disclaimer di bawah hasil" :value="$content['disclaimer'] ?? null" :max="600" :rows="3" required helper="Wajib ada: menjelaskan bahwa hasil simulasi adalah estimasi." />
<x-admin::cms.text-field name="whatsapp_label" label="Label tombol WhatsApp" :value="$content['whatsapp_label'] ?? null" :max="60" required />
<x-admin::cms.text-field name="whatsapp_message" label="Pesan WhatsApp" :value="$content['whatsapp_message'] ?? null" :max="400" :rows="4" required helper="[kelas], [setoran], [driver], dan [pendapatan] diganti hasil simulasi yang sedang tampil." />
