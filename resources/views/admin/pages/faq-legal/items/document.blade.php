<x-admin::cms.text-field :name="$base.'.name'" label="Jenis dokumen" :value="$item['name'] ?? null" :max="120" required />
<x-admin::cms.text-field :name="$base.'.number'" label="Nomor dokumen" :value="$item['number'] ?? null" :max="120" />
<x-admin::cms.text-field :name="$base.'.note'" label="Keterangan" :value="$item['note'] ?? null" :max="300" :rows="2" />
<x-admin::form.field :name="'content.'.$base.'.file_media_id'" label="File (opsional)">
    <x-admin::form.select :name="'content['.str_replace('.', '][', $base).'][file_media_id]'" :error-key="'content.'.$base.'.file_media_id'" :options="$mediaItems->pluck('original_name', 'id')" :selected="$item['file_media_id'] ?? null" placeholder="Tanpa file" />
</x-admin::form.field>
