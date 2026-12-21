<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.text-field name="battery_title" label="Judul kartu baterai" :value="$content['battery_title'] ?? null" :max="80" required />
<x-admin::cms.text-field name="battery_text" label="Isi kartu baterai" :value="$content['battery_text'] ?? null" :max="600" :rows="4" required />
<x-admin::cms.text-field name="bi_title" label="Judul kartu BI Checking" :value="$content['bi_title'] ?? null" :max="80" required />
<x-admin::cms.text-field name="bi_text" label="Isi kartu BI Checking" :value="$content['bi_text'] ?? null" :max="600" :rows="4" required />
<x-admin::cms.text-field name="fee_label" label="Label biaya tambahan" :value="$content['fee_label'] ?? null" :max="80" required />
<x-admin::cms.text-field name="fee_empty_text" label="Teks bila biaya tambahan belum diisi" :value="$content['fee_empty_text'] ?? null" :max="80" required helper="Nominalnya diatur di Pengaturan Website." />
