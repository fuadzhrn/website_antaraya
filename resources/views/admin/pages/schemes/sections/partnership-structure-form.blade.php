<x-admin::cms.heading-fields :content="$content" />
<p class="ca-admin-field__helper">Angka dan persentase diambil otomatis dari Pengaturan Website. Di sini hanya label dan teksnya. Empat label pertama (biaya, DP, kuota, masa) tampil di Header Halaman.</p>
@foreach (['fee_label' => 'Label biaya kemitraan', 'down_payment_label' => 'Label DP', 'quota_label' => 'Label kuota', 'term_label' => 'Label masa kemitraan', 'battery_title' => 'Judul blok baterai & tenor'] as $field => $label)
    <x-admin::cms.text-field :name="$field" :label="$label" :value="$content[$field] ?? null" :max="80" required />
@endforeach
<x-admin::cms.text-field name="battery_text" label="Isi blok baterai & tenor" :value="$content['battery_text'] ?? null" :max="600" :rows="5" required />
@foreach (['distribution_title' => 'Judul diagram pembagian setoran', 'provider_label' => 'Label penyedia motor', 'antaraya_label' => 'Label ANTARAYA', 'mitra_label' => 'Label mitra'] as $field => $label)
    <x-admin::cms.text-field :name="$field" :label="$label" :value="$content[$field] ?? null" :max="80" required />
@endforeach
