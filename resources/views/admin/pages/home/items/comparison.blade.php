<x-admin::cms.text-field :name="$base.'.aspect'" label="Aspek" :value="$item['aspect'] ?? null" :max="60" required />
<x-admin::cms.text-field :name="$base.'.petrol'" label="Motor bensin" :value="$item['petrol'] ?? null" :max="200" :rows="2" required />
<x-admin::cms.text-field :name="$base.'.electric'" label="Motor listrik" :value="$item['electric'] ?? null" :max="200" :rows="2" required />
