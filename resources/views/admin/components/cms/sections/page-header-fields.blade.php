{{-- Form berulang: header halaman. Aturan: PageSectionRequest::pageHeaderRules(). --}}
@props(['content', 'mediaItems' => []])

<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.image-fields name="image" label="Gambar (opsional)" :image="$content['image'] ?? []" :media-items="$mediaItems" />
