<?php

namespace App\Presenters\Pages;

class HomePresenter extends PagePresenter
{
    public function slug(): string
    {
        return 'home';
    }

    protected function extend(string $sectionKey, array $data): array
    {
        return match ($sectionKey) {
            'key-figures' => [...$data, 'figures' => $this->figures($data)],
            'partnership-summary' => [
                ...$data,
                'fee' => $this->text('{biaya_kemitraan}'),
                'down_payment' => $this->text('{dp_kemitraan}'),
                'term' => $this->text('{masa_kemitraan}'),
                'quota' => $this->text('{kuota_unit}'),
            ],
            default => $data,
        };
    }

    /**
     * Selama halaman Skema & Simulasi belum ada, "Hitung Simulasi" di hero
     * mengarah ke ringkasan kemitraan di halaman ini.
     */
    protected function finish(array $sections, array $raw): array
    {
        $cta = $raw['hero']['content']['primary_cta'] ?? [];

        if (($sections['hero']['primary_cta'] ?? null) === null
            && in_array($cta['type'] ?? null, ['route', 'anchor'], true)
            && $sections['partnership-summary']['is_active']) {
            $sections['hero']['primary_cta'] = $this->cta([...$cta, 'type' => 'anchor', 'target' => '#partnership-summary']);
        }

        return $sections;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<int, array{value: mixed, label: mixed}>
     */
    private function figures(array $data): array
    {
        $share = str_replace('%', '', "{$this->text('{persen_mitra}')} : {$this->text('{persen_antaraya}')}");

        return [
            ['value' => $this->text('{kuota_unit}'), 'label' => $data['quota_label']],
            ['value' => $this->text('{dp_kemitraan}'), 'label' => $data['down_payment_label']],
            ['value' => $share, 'label' => $data['share_label']],
            ['value' => $data['driver_value'], 'label' => $data['driver_label']],
        ];
    }
}
