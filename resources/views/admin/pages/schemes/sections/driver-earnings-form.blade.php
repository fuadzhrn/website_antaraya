<x-admin::cms.heading-fields :content="$content" />
@foreach (['class_label' => 'Judul kolom kelas motor', 'deposit_label' => 'Judul kolom setoran', 'gross_label' => 'Judul kolom pendapatan kotor', 'net_label' => 'Judul kolom pendapatan bersih'] as $field => $label)
    <x-admin::cms.text-field :name="$field" :label="$label" :value="$content[$field] ?? null" :max="80" required />
@endforeach
<x-admin::cms.repeater :page="$page" :section-key="$sectionKey" name="rows" label="Kelas motor" :items="$content['rows'] ?? []" item-view="admin.pages.schemes.items.earning" add-label="Tambah kelas" />
<x-admin::cms.text-field name="note" label="Catatan estimasi" :value="$content['note'] ?? null" :max="300" :rows="2" required helper="Wajib ada: menjelaskan bahwa angka penghasilan adalah estimasi." />
