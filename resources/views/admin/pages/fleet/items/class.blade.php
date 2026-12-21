<x-admin::form.field :name="'content.'.$base.'.class'" label="Kelas motor" helper="Menentukan badge dan rentang setoran, yang diambil otomatis dari Pengaturan Website." required>
    <x-admin::form.select :name="'content['.str_replace('.', '][', $base).'][class]'" :error-key="'content.'.$base.'.class'" :options="\App\Services\PartnershipSettingsService::KELAS_LABELS" :selected="$item['class'] ?? 'swap'" />
</x-admin::form.field>
<x-admin::cms.text-field :name="$base.'.name'" label="Nama kelas" :value="$item['name'] ?? null" :max="60" required />
<x-admin::cms.text-field :name="$base.'.example'" label="Contoh merek" :value="$item['example'] ?? null" :max="80" />
<x-admin::cms.text-field :name="$base.'.text'" label="Deskripsi" :value="$item['text'] ?? null" :max="300" :rows="3" required />
<x-admin::cms.image-fields :name="$base.'.image'" label="Gambar" :image="$item['image'] ?? []" :media-items="$mediaItems" />
