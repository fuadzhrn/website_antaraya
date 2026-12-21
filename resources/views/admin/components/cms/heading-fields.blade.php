{{-- Field standar judul section (CLAUDE.md 5A): eyebrow, title, subtitle. --}}
@props(['content', 'titleRequired' => true])

<x-admin::cms.text-field name="eyebrow" label="Teks kecil di atas judul" :value="$content['eyebrow'] ?? null" :max="80" />
<x-admin::cms.text-field name="title" label="Judul" :value="$content['title'] ?? null" :required="$titleRequired" />
<x-admin::cms.text-field name="subtitle" label="Sub-judul" :value="$content['subtitle'] ?? null" :max="500" :rows="3" />
