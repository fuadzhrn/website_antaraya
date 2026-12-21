<x-admin::cms.text-field :name="$base.'.title'" label="Judul" :value="$item['title'] ?? null" :max="80" required />
<x-admin::cms.text-field :name="$base.'.text'" label="Teks" :value="$item['text'] ?? null" :max="300" :rows="3" required />
