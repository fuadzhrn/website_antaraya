<?php

namespace App\Presenters\Pages;

use App\Services\PartnershipCalculator;
use App\Services\PartnershipSettingsService;
use App\Services\SimulationFormatterService;

class SchemesPresenter extends PagePresenter
{
    private const DEFAULT_CLASS = 'swap';

    /** Hasil PartnershipCalculator yang tampil sebagai Rupiah di kalkulator. */
    private const MONEY_KEYS = [
        'setoran_harian', 'laba_kotor', 'porsi_penyedia', 'laba_bersih', 'bagian_mitra', 'bagian_antaraya',
        'porsi_penyedia_harian', 'laba_bersih_harian', 'bagian_mitra_harian', 'bagian_antaraya_harian',
        'pendapatan_mitra_bulanan', 'total_selama_tenor',
    ];

    public function slug(): string
    {
        return 'schemes';
    }

    protected function extend(string $sectionKey, array $data): array
    {
        return match ($sectionKey) {
            'partnership-structure' => [
                ...$data,
                'distribution' => $this->distribution($data),
            ],
            'driver-earnings' => [
                ...$data,
                'rows' => array_map(fn (array $row) => [
                    ...$row,
                    'class_name' => PartnershipSettingsService::KELAS_LABELS[$row['class']],
                    'deposit' => $this->depositRange($row['class']),
                ], $data['rows']),
            ],
            'battery-bi-checking' => [
                ...$data,
                'fee' => $this->partnership->published()['biaya_bi_checking'] === null
                    ? $data['fee_empty_text']
                    : $this->text('{biaya_bi_checking}'),
            ],
            default => $data,
        };
    }

    protected function finish(array $sections, array $raw): array
    {
        // Kartu kalkulator menindih tepi bawah header hanya bila keduanya tampil.
        $overlap = $sections['page-header']['is_active'] && $sections['calculator']['is_active'];
        $labels = $sections['partnership-structure'];

        $sections['calculator'] = [
            ...$sections['calculator'],
            ...$this->calculator((string) ($raw['calculator']['content']['whatsapp_message'] ?? '')),
            'overlap' => $overlap,
        ];

        // Angka tampil di header; labelnya tetap diisi admin di partnership-structure.
        $sections['page-header'] = [
            ...$sections['page-header'],
            'overlap' => $overlap,
            'figures' => [
                ['value' => $this->text('{biaya_kemitraan}'), 'label' => $labels['fee_label']],
                ['value' => $this->text('{dp_kemitraan}'), 'label' => $labels['down_payment_label']],
                ['value' => $this->text('{kuota_unit}'), 'label' => $labels['quota_label']],
                ['value' => $this->text('{masa_kemitraan}'), 'label' => $labels['term_label']],
            ],
        ];

        return $sections;
    }

    /**
     * Bagian tiap pihak terhadap setoran, dari persentase di settings.
     *
     * @param array<string, mixed> $data
     * @return array<int, array{key: string, label: mixed, value: int|float, display: string}>
     */
    private function distribution(array $data): array
    {
        $calculator = $this->partnership->publishedCalculator();
        $result = $calculator->calculate(self::DEFAULT_CLASS, $calculator->setoranAcuan(self::DEFAULT_CLASS), 1);

        return array_map(fn (string $party, string $label) => [
            'key' => $party,
            'label' => $data[$label],
            'value' => $result["persen_efektif_{$party}"],
            'display' => $this->formatter()->formatPercentage($result["persen_efektif_{$party}"]),
        ], ['penyedia', 'antaraya', 'mitra'], ['provider_label', 'antaraya_label', 'mitra_label']);
    }

    /**
     * Keadaan awal kalkulator (dari URL bila valid) beserta hasilnya, serta
     * data untuk calculator.js. Semua angka dari settings yang sudah tayang.
     *
     * @return array<string, mixed>
     */
    private function calculator(string $messageTemplate): array
    {
        $calculator = $this->partnership->publishedCalculator();
        $published = $this->partnership->published();
        $classes = $this->classes($published);
        $state = $this->state($classes, $published);

        $result = $calculator->calculate($state['kelas'], $state['setoran'], $state['driver']);
        $money = array_map(fn (string $key) => $this->formatter()->formatRupiah($result[$key]), array_combine(self::MONEY_KEYS, self::MONEY_KEYS));
        $template = $this->text->plain($messageTemplate);

        return [
            'classes' => $classes,
            'state' => $state,
            'result' => $result,
            'money' => $money,
            'bep' => $this->partnership->bepText($result, $calculator),
            'days' => $published['hari_operasional'],
            'tenor' => $published['tenor_bulan'],
            'quota' => $published['kuota_unit'],
            'provider_percent' => $this->formatter()->formatPercentage($published['persen_penyedia_motor']),
            'mitra_percent' => $this->formatter()->formatPercentage($published['persen_mitra']),
            'antaraya_percent' => $this->formatter()->formatPercentage($result['persen_antaraya']),
            'message' => strtr($template, [
                '[kelas]' => $classes[$state['kelas']]['label'],
                '[setoran]' => $money['setoran_harian'],
                '[driver]' => "{$state['driver']} driver",
                '[pendapatan]' => $money['pendapatan_mitra_bulanan'],
            ]),
            'config' => [
                'settings' => $published,
                'classes' => $classes,
                'defaultDriver' => $published['driver_aktif_default'],
                'messageTemplate' => $template,
            ],
        ];
    }

    /**
     * @param array<string, int|float|null> $published
     * @return array<string, array{label: string, range: string, min: int, max: int, default: int, step: int}>
     */
    private function classes(array $published): array
    {
        $classes = [];

        foreach (PartnershipCalculator::KELAS as $kelas) {
            [$min, $max, $default] = [$published["setoran_{$kelas}_min"], $published["setoran_{$kelas}_max"], $published["setoran_{$kelas}_acuan"]];

            $classes[$kelas] = [
                'label' => PartnershipSettingsService::KELAS_LABELS[$kelas],
                'range' => $this->depositRange($kelas),
                'min' => $min,
                'max' => $max,
                'default' => $default,
                // Langkah 1.000, kecuali batas/acuan dari admin bukan kelipatannya.
                'step' => ($max - $min) % 1000 === 0 && ($default - $min) % 1000 === 0 ? 1000 : 1,
            ];
        }

        return $classes;
    }

    /**
     * ?kelas=&setoran=&driver= agar simulasi bisa dibagikan. Nilai yang
     * tidak valid diabaikan satu per satu dan kembali ke default.
     *
     * @param array<string, array<string, mixed>> $classes
     * @param array<string, int|float|null> $published
     * @return array{kelas: string, setoran: int, driver: int}
     */
    private function state(array $classes, array $published): array
    {
        $kelas = request()->query('kelas');
        $kelas = is_string($kelas) && isset($classes[$kelas]) ? $kelas : self::DEFAULT_CLASS;
        ['min' => $min, 'max' => $max, 'default' => $default, 'step' => $step] = $classes[$kelas];

        $setoran = filter_var(request()->query('setoran'), FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
        $driver = filter_var(request()->query('driver'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => $published['kuota_unit']]]);

        return [
            'kelas' => $kelas,
            'setoran' => $setoran !== false && ($setoran - $min) % $step === 0 ? $setoran : $default,
            'driver' => $driver !== false ? $driver : $published['driver_aktif_default'],
        ];
    }

    private function formatter(): SimulationFormatterService
    {
        return app(SimulationFormatterService::class);
    }
}
