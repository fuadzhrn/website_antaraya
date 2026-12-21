<x-admin::cms.text-field name="eyebrow" label="Teks kecil di atas judul" :value="$content['eyebrow'] ?? null" :max="80" />
<x-admin::cms.text-field name="title" label="Judul" :value="$content['title'] ?? null" required />
<x-admin::cms.text-field name="text" label="Profil program" :value="$content['text'] ?? null" :max="1500" :rows="6" required />
<x-admin::cms.text-field name="value_title" label="Judul proposisi nilai" :value="$content['value_title'] ?? null" :max="80" required />
@foreach (['mitra' => 'Mitra', 'driver' => 'Driver'] as $party => $label)
    <x-admin::cms.text-field :name="$party.'_title'" :label="'Judul solusi '.$label" :value="$content[$party.'_title'] ?? null" :max="80" required />
    <x-admin::cms.text-field :name="$party.'_text'" :label="'Isi solusi '.$label" :value="$content[$party.'_text'] ?? null" :max="300" :rows="3" required />
@endforeach
