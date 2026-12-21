<?php

namespace App\Services;

use App\Exceptions\PartnershipCalculationException as CalculationException;

/**
 * Satu-satunya tempat rumus simulasi kemitraan (CLAUDE.md bagian 6).
 *
 * Murni: tidak membaca database, config, atau request. Nilai pengaturan
 * diberikan lewat constructor; pakai PartnershipSettingsService untuk
 * membuat calculator dari nilai yang sudah tayang atau dari draft.
 *
 * Kembaran browser: public/assets/js/pages/schemes/partnership-calculator.js.
 * Setiap perubahan rumus WAJIB dilakukan di kedua file; keduanya diuji
 * dengan fixture yang sama (tests/Fixtures/partnership-cases.json).
 *
 * Ketelitian: semua hitungan memakai bilangan bulat. Persen disimpan
 * sebagai per-sepuluh-ribu (35,25% = 3525), sehingga bagian mitra adalah
 * pecahan eksak dengan penyebut SCALE. Pembulatan ke Rupiah terdekat
 * (setengah ke atas) hanya terjadi saat hasil dikeluarkan.
 */
final class PartnershipCalculator
{
    /** 100% = 10.000 */
    private const PERCENT_SCALE = 10_000;

    /** Penyebut hasil kali dua persentase */
    private const SCALE = self::PERCENT_SCALE * self::PERCENT_SCALE;

    public const KELAS = ['swap', 'baas', 'maxi'];

    private const INTEGER_LIMITS = [
        'biaya_kemitraan' => [0, 1_000_000_000],
        'kuota_unit' => [1, 500],
        'hari_operasional' => [1, 31],
        'tenor_bulan' => [1, 60],
    ];

    private const SETORAN_MAX = 1_000_000;

    /** @var array<string, int> */
    private array $settings = [];

    /**
     * @param array<string, int|float|string|null> $settings key sesuai CLAUDE.md
     *                                                       bagian 6; key lain diabaikan
     *
     * @throws CalculationException bila ada pengaturan yang hilang atau di luar batas
     */
    public function __construct(array $settings)
    {
        foreach (self::INTEGER_LIMITS as $key => [$min, $max]) {
            $this->settings[$key] = $this->integerSetting($settings, $key, $min, $max);
        }

        foreach (self::KELAS as $kelas) {
            foreach (['min', 'max', 'acuan'] as $suffix) {
                $key = "setoran_{$kelas}_{$suffix}";
                $this->settings[$key] = $this->integerSetting($settings, $key, 0, self::SETORAN_MAX);
            }

            if ($this->settings["setoran_{$kelas}_min"] > $this->settings["setoran_{$kelas}_acuan"]
                || $this->settings["setoran_{$kelas}_acuan"] > $this->settings["setoran_{$kelas}_max"]) {
                throw $this->invalidSetting("setoran_{$kelas}_*", 'harus berurutan min <= acuan <= max');
            }
        }

        foreach (['persen_penyedia_motor', 'persen_mitra'] as $key) {
            $this->settings[$key] = $this->percentSetting($settings, $key);
        }
    }

    /**
     * Hitung satu skenario: satu kelas motor, satu nilai setoran harian, dan
     * sejumlah driver aktif. Nilai laba/bagian adalah PER SATU DRIVER;
     * pendapatan_mitra_bulanan, BEP, dan total untuk semua driver aktif.
     *
     * @return array{
     *     kelas: string, setoran_harian: int, jumlah_driver_aktif: int,
     *     laba_kotor: int, porsi_penyedia: int, laba_bersih: int, bagian_mitra: int, bagian_antaraya: int,
     *     laba_kotor_harian: int, porsi_penyedia_harian: int, laba_bersih_harian: int, bagian_mitra_harian: int, bagian_antaraya_harian: int,
     *     pendapatan_mitra_bulanan: int, estimasi_bep_bulan: ?int, bep_dalam_tenor: bool,
     *     minimal_driver_bep_dalam_tenor: ?int, total_selama_tenor: int,
     *     persen_antaraya: int|float, persen_efektif_penyedia: int|float, persen_efektif_mitra: int|float, persen_efektif_antaraya: int|float
     * }
     *
     * estimasi_bep_bulan dan minimal_driver_bep_dalam_tenor bernilai null
     * bila bagian mitra nol (BEP tidak akan pernah tercapai).
     * minimal_driver_bep_dalam_tenor bisa melebihi kuota_unit.
     *
     * @throws CalculationException
     */
    public function calculate(string $kelas, int|float $setoranHarian, int|float $jumlahDriverAktif): array
    {
        $this->assertKelas($kelas);
        $setoran = $this->assertSetoran($kelas, $setoranHarian);
        $driver = $this->assertDriver($jumlahDriverAktif);

        $hari = $this->settings['hari_operasional'];
        $tenor = $this->settings['tenor_bulan'];
        $biaya = $this->settings['biaya_kemitraan'];
        $penyedia = $this->settings['persen_penyedia_motor'];
        $mitra = $this->settings['persen_mitra'];

        // Bobot tiap pihak terhadap setoran, dengan penyebut SCALE.
        $bobotPenyedia = $penyedia * self::PERCENT_SCALE;
        $bobotBersih = (self::PERCENT_SCALE - $penyedia) * self::PERCENT_SCALE;
        $bobotMitra = (self::PERCENT_SCALE - $penyedia) * $mitra;
        $bobotAntaraya = $bobotBersih - $bobotMitra;

        $kotor = $setoran * $hari;
        $mitraPerDriver = $kotor * $bobotMitra;           // eksak, penyebut SCALE
        $mitraSemuaDriver = $mitraPerDriver * $driver;    // eksak, penyebut SCALE

        $bep = $this->ceilDivideOrNull($biaya * self::SCALE, $mitraSemuaDriver);
        $minimalDriver = $this->ceilDivideOrNull($biaya * self::SCALE, $mitraPerDriver * $tenor);

        return [
            'kelas' => $kelas,
            'setoran_harian' => $setoran,
            'jumlah_driver_aktif' => $driver,

            'laba_kotor' => $kotor,
            'porsi_penyedia' => $this->roundDivide($kotor * $bobotPenyedia, self::SCALE),
            'laba_bersih' => $this->roundDivide($kotor * $bobotBersih, self::SCALE),
            'bagian_mitra' => $this->roundDivide($mitraPerDriver, self::SCALE),
            'bagian_antaraya' => $this->roundDivide($kotor * $bobotAntaraya, self::SCALE),

            // Nilai bulanan / hari_operasional = setoran x bobot.
            'laba_kotor_harian' => $setoran,
            'porsi_penyedia_harian' => $this->roundDivide($setoran * $bobotPenyedia, self::SCALE),
            'laba_bersih_harian' => $this->roundDivide($setoran * $bobotBersih, self::SCALE),
            'bagian_mitra_harian' => $this->roundDivide($setoran * $bobotMitra, self::SCALE),
            'bagian_antaraya_harian' => $this->roundDivide($setoran * $bobotAntaraya, self::SCALE),

            'pendapatan_mitra_bulanan' => $this->roundDivide($mitraSemuaDriver, self::SCALE),
            'estimasi_bep_bulan' => $bep,
            'bep_dalam_tenor' => $bep !== null && $bep <= $tenor,
            'minimal_driver_bep_dalam_tenor' => $minimalDriver === null ? null : max(1, $minimalDriver),
            // Bagian bulat dan sisa dikalikan terpisah agar tidak meluap.
            'total_selama_tenor' => intdiv($mitraSemuaDriver, self::SCALE) * $tenor
                + $this->roundDivide(($mitraSemuaDriver % self::SCALE) * $tenor, self::SCALE),

            'persen_antaraya' => $this->percent((self::PERCENT_SCALE - $mitra) * self::PERCENT_SCALE),
            'persen_efektif_penyedia' => $this->percent($bobotPenyedia),
            'persen_efektif_mitra' => $this->percent($bobotMitra),
            'persen_efektif_antaraya' => $this->percent($bobotAntaraya),
        ];
    }

    /** Setoran acuan (nilai awal kalkulator) untuk satu kelas motor. */
    public function setoranAcuan(string $kelas): int
    {
        $this->assertKelas($kelas);

        return $this->settings["setoran_{$kelas}_acuan"];
    }

    public function kuotaUnit(): int
    {
        return $this->settings['kuota_unit'];
    }

    public function tenorBulan(): int
    {
        return $this->settings['tenor_bulan'];
    }

    private function assertKelas(string $kelas): void
    {
        if (! in_array($kelas, self::KELAS, true)) {
            throw new CalculationException(
                CalculationException::KELAS_TIDAK_DIKENAL,
                sprintf('Kelas motor "%s" tidak dikenal. Pilihan: %s.', $kelas, implode(', ', self::KELAS)),
            );
        }
    }

    private function assertSetoran(string $kelas, int|float $setoran): int
    {
        $min = $this->settings["setoran_{$kelas}_min"];
        $max = $this->settings["setoran_{$kelas}_max"];

        if (! $this->isWhole($setoran) || $setoran < $min || $setoran > $max) {
            throw new CalculationException(
                CalculationException::SETORAN_TIDAK_VALID,
                sprintf('Setoran harian %s tidak valid untuk kelas %s: harus bilangan bulat %d sampai %d.', $setoran, $kelas, $min, $max),
            );
        }

        return (int) $setoran;
    }

    private function assertDriver(int|float $driver): int
    {
        $kuota = $this->settings['kuota_unit'];

        if (! $this->isWhole($driver) || $driver < 1 || $driver > $kuota) {
            throw new CalculationException(
                CalculationException::DRIVER_TIDAK_VALID,
                sprintf('Jumlah driver aktif %s tidak valid: harus bilangan bulat 1 sampai %d (kuota).', $driver, $kuota),
            );
        }

        return (int) $driver;
    }

    private function isWhole(int|float $value): bool
    {
        return is_int($value) || (is_finite($value) && floor($value) === $value);
    }

    /** @param array<string, mixed> $settings */
    private function integerSetting(array $settings, string $key, int $min, int $max): int
    {
        $value = $settings[$key] ?? null;

        if (! is_numeric($value) || ! $this->isWhole($value + 0) || $value < $min || $value > $max) {
            throw $this->invalidSetting($key, "harus bilangan bulat {$min} sampai {$max}");
        }

        return (int) $value;
    }

    /**
     * Persen 0-100 dengan maksimal 2 desimal, menjadi per-sepuluh-ribu.
     *
     * @param array<string, mixed> $settings
     */
    private function percentSetting(array $settings, string $key): int
    {
        $value = $settings[$key] ?? null;

        if (is_numeric($value) && $value >= 0 && $value <= 100) {
            $scaled = (int) round((float) $value * 100);

            if (abs((float) $value * 100 - $scaled) < 1e-6) {
                return $scaled;
            }
        }

        throw $this->invalidSetting($key, 'harus 0 sampai 100 dengan maksimal 2 angka desimal');
    }

    private function invalidSetting(string $key, string $rule): CalculationException
    {
        return new CalculationException(
            CalculationException::PENGATURAN_TIDAK_VALID,
            "Pengaturan kemitraan \"{$key}\" tidak valid: {$rule}.",
        );
    }

    /** Pembagian bulat, setengah dibulatkan ke atas (nilai selalu >= 0). */
    private function roundDivide(int $numerator, int $denominator): int
    {
        return intdiv($numerator, $denominator)
            + ($numerator % $denominator * 2 >= $denominator ? 1 : 0);
    }

    private function ceilDivideOrNull(int $numerator, int $denominator): ?int
    {
        if ($denominator === 0) {
            return $numerator === 0 ? 0 : null;
        }

        return intdiv($numerator, $denominator) + ($numerator % $denominator > 0 ? 1 : 0);
    }

    /** Bobot (penyebut SCALE) menjadi persen dengan maksimal 2 desimal. */
    private function percent(int $weight): int|float
    {
        $hundredths = $this->roundDivide($weight, self::PERCENT_SCALE);

        return $hundredths % 100 === 0 ? intdiv($hundredths, 100) : $hundredths / 100;
    }
}
