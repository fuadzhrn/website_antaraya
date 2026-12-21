<p class="ca-admin-field__helper">Angka kuota, DP, dan bagi hasil diambil otomatis dari Pengaturan Website. Di sini hanya labelnya.</p>
<x-admin::cms.text-field name="title" label="Judul (hanya dibaca pembaca layar)" :value="$content['title'] ?? null" required />
<x-admin::cms.text-field name="quota_label" label="Label kuota" :value="$content['quota_label'] ?? null" :max="60" required />
<x-admin::cms.text-field name="down_payment_label" label="Label DP" :value="$content['down_payment_label'] ?? null" :max="60" required />
<x-admin::cms.text-field name="share_label" label="Label bagi hasil" :value="$content['share_label'] ?? null" :max="60" required />
<x-admin::cms.text-field name="driver_value" label="Teks besar untuk driver" :value="$content['driver_value'] ?? null" :max="20" required />
<x-admin::cms.text-field name="driver_label" label="Label untuk driver" :value="$content['driver_label'] ?? null" :max="60" required />
