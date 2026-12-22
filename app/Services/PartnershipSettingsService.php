<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\SiteSettingDraft;
use App\Models\User;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

/**
 * Baca/tulis variabel kemitraan (grup settings `partnership`) beserta alur
 * draft -> publish. Situs publik hanya boleh memakai published() dan
 * publishedCalculator(); nilai draft hanya untuk panel admin.
 */
class PartnershipSettingsService
{
    public const GROUP = 'partnership';

    public const KELAS_LABELS = [
        'swap' => 'SWAP / Komuter',
        'baas' => 'BaaS / Menengah',
        'maxi' => 'MAXI / Flagship',
    ];

    public const EVENT_DRAFT_SAVED = 'settings.partnership_draft_saved';

    public const EVENT_DRAFT_DISCARDED = 'settings.partnership_draft_discarded';

    public const EVENT_PUBLISHED = 'settings.partnership_published';

    public function __construct(
        private readonly SettingsService $settings,
        private readonly ActivityLogService $activityLog,
        private readonly SimulationFormatterService $formatter,
    ) {
    }

    /** @return array<string, array<string, mixed>> definisi field dari config */
    public function fields(): array
    {
        return config('site-settings.groups.'.self::GROUP.'.fields');
    }

    /**
     * Nilai yang sedang tayang, sudah bertipe angka.
     *
     * @return array<string, int|float|null>
     */
    public function published(): array
    {
        return $this->cast($this->settings->group(self::GROUP));
    }

    public function draft(): ?SiteSettingDraft
    {
        return SiteSettingDraft::with('updatedBy')->where('group', self::GROUP)->first();
    }

    /**
     * Nilai untuk form admin: draft bila ada, selain itu nilai tayang. Key
     * yang belum dikenal saat draft dibuat memakai nilai tayang.
     *
     * @return array<string, int|float|null>
     */
    public function editorValues(?SiteSettingDraft $draft = null): array
    {
        return $draft ? $this->cast([...$this->published(), ...$draft->values]) : $this->published();
    }

    public function publishedCalculator(): PartnershipCalculator
    {
        return new PartnershipCalculator($this->published());
    }

    public function draftCalculator(?SiteSettingDraft $draft = null): PartnershipCalculator
    {
        return new PartnershipCalculator($this->editorValues($draft ?? $this->draft()));
    }

    /**
     * Aturan per field (dari config) + validasi silang antar field.
     *
     * @param array<string, mixed> $values
     */
    public function validator(array $values): ValidatorContract
    {
        $fields = $this->fields();

        $validator = Validator::make(
            $values,
            array_map(fn (array $field) => $field['rules'], $fields),
            [],
            array_map(fn (array $field) => $field['label'], $fields),
        );

        return $validator->after(function (ValidatorContract $validator) use ($values, $fields) {
            $lessOrEqual = [
                ['dp_kemitraan', 'biaya_kemitraan'],
                ['driver_aktif_default', 'kuota_unit'],
            ];

            foreach (PartnershipCalculator::KELAS as $kelas) {
                $lessOrEqual[] = ["setoran_{$kelas}_min", "setoran_{$kelas}_acuan"];
                $lessOrEqual[] = ["setoran_{$kelas}_acuan", "setoran_{$kelas}_max"];
            }

            foreach ($lessOrEqual as [$smaller, $larger]) {
                if ($validator->errors()->hasAny([$smaller, $larger])) {
                    continue; // Sudah ada pesan yang lebih dasar.
                }

                if ($values[$smaller] > $values[$larger]) {
                    $validator->errors()->add($smaller, sprintf(
                        '%s tidak boleh lebih besar dari %s.',
                        $fields[$smaller]['label'],
                        $fields[$larger]['label'],
                    ));
                }
            }
        });
    }

    /**
     * Simpan draft. Bila nilainya sama persis dengan yang tayang, tidak ada
     * yang perlu dipublikasikan sehingga draft (bila ada) dihapus.
     *
     * @param array<string, mixed> $values nilai yang SUDAH divalidasi
     * @return bool true bila ada draft yang tersimpan
     */
    public function saveDraft(array $values, User $admin): bool
    {
        $values = $this->cast($values);

        if ($this->changes($this->published(), $values) === []) {
            if ($this->draft()) {
                $this->discardDraft($admin);
            }

            return false;
        }

        $draft = SiteSettingDraft::where('group', self::GROUP)->first() ?? new SiteSettingDraft();
        $draft->group = self::GROUP;
        $draft->values = $values;
        $draft->updated_by = $admin->id;
        $draft->save();

        $this->activityLog->record(self::EVENT_DRAFT_SAVED, causer: $admin);

        return true;
    }

    public function discardDraft(User $admin): void
    {
        if (SiteSettingDraft::where('group', self::GROUP)->delete() > 0) {
            $this->activityLog->record(self::EVENT_DRAFT_DISCARDED, causer: $admin);
        }
    }

    /**
     * Tayangkan draft: tulis ke site_settings, catat nilai lama & baru tiap
     * key di activity log, hapus draft, lalu bersihkan cache settings.
     *
     * @return array<string, array{old: int|float|null, new: int|float|null}> key yang berubah
     *
     * @throws RuntimeException 'no_draft' bila tidak ada draft, atau
     *                          'invalid_draft' bila draft tidak lagi lolos validasi
     */
    public function publish(User $admin): array
    {
        $changes = DB::transaction(function () use ($admin) {
            $draft = SiteSettingDraft::where('group', self::GROUP)->lockForUpdate()->first();

            if (! $draft) {
                throw new RuntimeException('no_draft');
            }

            $values = $this->editorValues($draft);

            if ($this->validator($values)->fails()) {
                throw new RuntimeException('invalid_draft');
            }

            $changes = $this->changes($this->published(), $values);

            $this->settings->publishGroup(self::GROUP, $values);
            $draft->delete();

            if ($changes !== []) {
                $this->activityLog->record(self::EVENT_PUBLISHED, causer: $admin, changes: $changes);
            }

            return $changes;
        });

        $this->settings->forgetCache();

        return $changes;
    }

    /** @return Collection<int, ActivityLog> publikasi terakhir, terbaru dulu */
    public function recentPublications(int $limit = 5): Collection
    {
        return ActivityLog::with('causer')
            ->where('event', self::EVENT_PUBLISHED)
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    /**
     * @param array<string, int|float|null> $old
     * @param array<string, int|float|null> $new
     * @return array<string, array{old: int|float|null, new: int|float|null}>
     */
    public function changes(array $old, array $new): array
    {
        $changes = [];

        foreach (array_keys($this->fields()) as $key) {
            if ($old[$key] !== $new[$key]) {
                $changes[$key] = ['old' => $old[$key], 'new' => $new[$key]];
            }
        }

        return $changes;
    }

    /** Nilai siap tampil, mis. "Rp18.000.000", "50 unit", "35%". */
    public function display(string $key, int|float|null $value): ?string
    {
        $field = $this->fields()[$key] ?? null;

        if ($field === null) {
            return null;
        }

        return $this->formatter->displayValue($value, $field['format']) ?? $field['empty_text'] ?? '';
    }

    /**
     * Tabel contoh: setoran acuan tiap kelas x beberapa jumlah driver aktif.
     * Jumlah di atas kuota dilewati, yang kembar disatukan.
     *
     * @param array<int, int> $driverCounts
     * @return array<int, array{kelas_label: string, setoran: string, driver: string, bagian_mitra: string, pendapatan_mitra: string, bep: string, minimal_driver: ?string, hasil: array<string, mixed>}>
     */
    public function examples(PartnershipCalculator $calculator, array $driverCounts): array
    {
        $driverCounts = array_unique(array_filter(
            $driverCounts,
            fn (int $count) => $count >= 1 && $count <= $calculator->kuotaUnit(),
        ));

        $rows = [];

        foreach (PartnershipCalculator::KELAS as $kelas) {
            foreach ($driverCounts as $count) {
                $result = $calculator->calculate($kelas, $calculator->setoranAcuan($kelas), $count);

                $rows[] = [
                    'kelas_label' => self::KELAS_LABELS[$kelas],
                    'setoran' => $this->formatter->formatRupiah($result['setoran_harian']),
                    'driver' => $this->formatter->displayValue($count, 'drivers'),
                    'bagian_mitra' => $this->formatter->formatRupiah($result['bagian_mitra']),
                    'pendapatan_mitra' => $this->formatter->formatRupiah($result['pendapatan_mitra_bulanan']),
                    ...$this->bepText($result, $calculator),
                    // Versi ringkas untuk tabel admin (BEP maksimal 2 baris).
                    'minimal_driver_short' => $result['bep_dalam_tenor'] || $result['minimal_driver_bep_dalam_tenor'] === null
                        ? null
                        : "Minimal {$result['minimal_driver_bep_dalam_tenor']} driver"
                            .($result['minimal_driver_bep_dalam_tenor'] > $calculator->kuotaUnit() ? ' (melebihi kuota)' : ''),
                    'hasil' => $result,
                ];
            }
        }

        return $rows;
    }

    /**
     * Teks BEP sesuai keputusan di CLAUDE.md bagian 6.
     *
     * @param array<string, mixed> $result keluaran PartnershipCalculator::calculate()
     * @return array{bep: string, minimal_driver: ?string}
     */
    public function bepText(array $result, PartnershipCalculator $calculator): array
    {
        if ($result['bep_dalam_tenor']) {
            return [
                'bep' => $this->formatter->displayValue($result['estimasi_bep_bulan'], 'months'),
                'minimal_driver' => null,
            ];
        }

        $minimal = $result['minimal_driver_bep_dalam_tenor'];
        $minimalText = null;

        if ($minimal !== null) {
            $minimalText = "Minimal {$minimal} driver aktif untuk BEP dalam masa tenor";
            $minimalText .= $minimal > $calculator->kuotaUnit() ? " (melebihi kuota {$calculator->kuotaUnit()} unit)" : '';
        }

        return [
            'bep' => "Belum tercapai dalam masa tenor {$calculator->tenorBulan()} bulan",
            'minimal_driver' => $minimalText,
        ];
    }

    /**
     * site_settings menyimpan teks; ubah ke angka. Nilai kosong pada field
     * wajib (seharusnya tidak pernah terjadi) kembali ke default config.
     *
     * @param array<string, mixed> $values
     * @return array<string, int|float|null>
     */
    private function cast(array $values): array
    {
        $result = [];

        foreach ($this->fields() as $key => $field) {
            $value = $values[$key] ?? null;

            if (! is_numeric($value)) {
                $value = in_array('nullable', $field['rules'], true) ? null : $field['default'];
            }

            if ($value !== null) {
                $value += 0;
                $value = is_float($value) && floor($value) === $value ? (int) $value : $value;
            }

            $result[$key] = $value;
        }

        return $result;
    }
}
