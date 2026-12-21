@include('admin.pages.how-it-works.items.step')
<x-admin::cms.image-fields :name="$base.'.image'" label="Gambar" :image="$item['image'] ?? []" :media-items="$mediaItems" />
