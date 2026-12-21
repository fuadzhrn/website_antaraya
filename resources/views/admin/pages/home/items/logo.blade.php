<x-admin::cms.text-field :name="$base.'.name'" label="Nama" :value="$item['name'] ?? null" :max="60" required />
<x-admin::cms.image-fields :name="$base.'.logo'" label="Logo" :image="$item['logo'] ?? []" :media-items="$mediaItems" />
