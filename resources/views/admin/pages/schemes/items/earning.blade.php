<x-admin::form.field :name="'content.'.$base.'.class'" label="Kelas motor" helper="Rentang setoran diambil otomatis dari Pengaturan Website." required>
    <x-admin::form.select :name="'content['.str_replace('.', '][', $base).'][class]'" :error-key="'content.'.$base.'.class'" :options="\App\Services\PartnershipSettingsService::KELAS_LABELS" :selected="$item['class'] ?? 'swap'" />
</x-admin::form.field>
<x-admin::cms.text-field :name="$base.'.gross'" label="Asumsi pendapatan kotor per hari" :value="$item['gross'] ?? null" :max="60" required />
<x-admin::cms.text-field :name="$base.'.net'" label="Estimasi pendapatan bersih per hari" :value="$item['net'] ?? null" :max="60" required />
