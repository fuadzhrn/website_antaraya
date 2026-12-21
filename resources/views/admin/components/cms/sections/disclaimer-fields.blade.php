{{-- Form berulang: disclaimer. Aturan: PageSectionRequest::disclaimerRules(). --}}
@props(['content'])

<x-admin::cms.text-field name="title" label="Judul" :value="$content['title'] ?? null" />
<x-admin::cms.text-field name="text" label="Isi disclaimer" :value="$content['text'] ?? null" :max="3000" :rows="6" required />
