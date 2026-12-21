<x-admin::form.field :name="'content.'.$base.'.icon'" label="Ikon" required>
    <x-admin::form.select :name="'content['.str_replace('.', '][', $base).'][icon]'" :error-key="'content.'.$base.'.icon'" :options="config('cms.icons')" :selected="$item['icon'] ?? 'handshake'" />
</x-admin::form.field>
<x-admin::cms.text-field :name="$base.'.title'" label="Judul kartu" :value="$item['title'] ?? null" :max="80" required />
<x-admin::cms.text-field :name="$base.'.text'" label="Isi kartu" :value="$item['text'] ?? null" :max="300" :rows="3" required />
