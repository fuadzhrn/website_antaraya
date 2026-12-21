/*
 * ANTARAYA — Rumus simulasi kemitraan untuk browser (tanpa DOM).
 *
 * Kembaran persis App\Services\PartnershipCalculator (PHP). Setiap perubahan
 * rumus WAJIB dilakukan di kedua file; keduanya diuji dengan fixture yang
 * sama: tests/Fixtures/partnership-cases.json (php artisan test, npm run
 * test:js).
 *
 * ES module: `import { createPartnershipCalculator } from '...'` di Node, atau
 * dari <script type="module"> di browser. Nilai `settings` dikirim server
 * lewat @json — jangan menulis angka kemitraan di file JavaScript.
 *
 * Ketelitian: hitungan memakai BigInt (pecahan eksak dengan penyebut SCALE).
 * Pembulatan ke Rupiah terdekat (setengah ke atas) hanya saat hasil keluar.
 */

const PERCENT_SCALE = 10_000n; // 100% = 10.000
const SCALE = PERCENT_SCALE * PERCENT_SCALE;
const SETORAN_MAX = 1_000_000;

const INTEGER_LIMITS = {
    biaya_kemitraan: [0, 1_000_000_000],
    kuota_unit: [1, 500],
    hari_operasional: [1, 31],
    tenor_bulan: [1, 60],
};

export const KELAS = ['swap', 'baas', 'maxi'];

/** `reason` = kode yang sama dengan PartnershipCalculationException di PHP. */
export class PartnershipCalculationError extends Error {
    constructor(reason, message) {
        super(message);
        this.name = 'PartnershipCalculationError';
        this.reason = reason;
    }
}

const invalidSetting = (key, rule) =>
    new PartnershipCalculationError('pengaturan_tidak_valid', `Pengaturan kemitraan "${key}" tidak valid: ${rule}.`);

const toNumber = (value) => {
    if (typeof value === 'number') {
        return value;
    }

    return typeof value === 'string' && value.trim() !== '' ? Number(value) : NaN;
};

function integerSetting(settings, key, min, max) {
    const value = toNumber(settings[key]);

    if (!Number.isInteger(value) || value < min || value > max) {
        throw invalidSetting(key, `harus bilangan bulat ${min} sampai ${max}`);
    }

    return value;
}

/** Persen 0-100 dengan maksimal 2 desimal, menjadi per-sepuluh-ribu. */
function percentSetting(settings, key) {
    const value = toNumber(settings[key]);

    if (value >= 0 && value <= 100) {
        const scaled = Math.round(value * 100);

        if (Math.abs(value * 100 - scaled) < 1e-6) {
            return BigInt(scaled);
        }
    }

    throw invalidSetting(key, 'harus 0 sampai 100 dengan maksimal 2 angka desimal');
}

/** Pembagian bulat, setengah dibulatkan ke atas (nilai selalu >= 0). */
const roundDivide = (numerator, denominator) =>
    Number(numerator / denominator + ((numerator % denominator) * 2n >= denominator ? 1n : 0n));

function ceilDivideOrNull(numerator, denominator) {
    if (denominator === 0n) {
        return numerator === 0n ? 0 : null;
    }

    return Number(numerator / denominator + (numerator % denominator > 0n ? 1n : 0n));
}

/** Bobot (penyebut SCALE) menjadi persen dengan maksimal 2 desimal. */
const percent = (weight) => roundDivide(weight, PERCENT_SCALE) / 100;

export function createPartnershipCalculator(rawSettings) {
    const settings = {};

    for (const [key, [min, max]] of Object.entries(INTEGER_LIMITS)) {
        settings[key] = integerSetting(rawSettings, key, min, max);
    }

    for (const kelas of KELAS) {
        const [min, max, acuan] = ['min', 'max', 'acuan'].map((suffix) => {
            const key = `setoran_${kelas}_${suffix}`;

            return (settings[key] = integerSetting(rawSettings, key, 0, SETORAN_MAX));
        });

        if (min > acuan || acuan > max) {
            throw invalidSetting(`setoran_${kelas}_*`, 'harus berurutan min <= acuan <= max');
        }
    }

    const penyedia = percentSetting(rawSettings, 'persen_penyedia_motor');
    const mitra = percentSetting(rawSettings, 'persen_mitra');

    function assertKelas(kelas) {
        if (!KELAS.includes(kelas)) {
            throw new PartnershipCalculationError(
                'kelas_tidak_dikenal',
                `Kelas motor "${kelas}" tidak dikenal. Pilihan: ${KELAS.join(', ')}.`,
            );
        }
    }

    /**
     * Nilai laba/bagian adalah PER SATU DRIVER; pendapatan_mitra_bulanan,
     * BEP, dan total untuk semua driver aktif. Lihat dokumentasi PHP.
     */
    function calculate(kelas, setoranHarian, jumlahDriverAktif) {
        assertKelas(kelas);

        const min = settings[`setoran_${kelas}_min`];
        const max = settings[`setoran_${kelas}_max`];

        if (!Number.isInteger(setoranHarian) || setoranHarian < min || setoranHarian > max) {
            throw new PartnershipCalculationError(
                'setoran_tidak_valid',
                `Setoran harian ${setoranHarian} tidak valid untuk kelas ${kelas}: harus bilangan bulat ${min} sampai ${max}.`,
            );
        }

        if (!Number.isInteger(jumlahDriverAktif) || jumlahDriverAktif < 1 || jumlahDriverAktif > settings.kuota_unit) {
            throw new PartnershipCalculationError(
                'driver_tidak_valid',
                `Jumlah driver aktif ${jumlahDriverAktif} tidak valid: harus bilangan bulat 1 sampai ${settings.kuota_unit} (kuota).`,
            );
        }

        const setoran = BigInt(setoranHarian);
        const driver = BigInt(jumlahDriverAktif);
        const tenor = BigInt(settings.tenor_bulan);
        const biaya = BigInt(settings.biaya_kemitraan);

        // Bobot tiap pihak terhadap setoran, dengan penyebut SCALE.
        const bobotPenyedia = penyedia * PERCENT_SCALE;
        const bobotBersih = (PERCENT_SCALE - penyedia) * PERCENT_SCALE;
        const bobotMitra = (PERCENT_SCALE - penyedia) * mitra;
        const bobotAntaraya = bobotBersih - bobotMitra;

        const kotor = setoran * BigInt(settings.hari_operasional);
        const mitraPerDriver = kotor * bobotMitra;
        const mitraSemuaDriver = mitraPerDriver * driver;

        const bep = ceilDivideOrNull(biaya * SCALE, mitraSemuaDriver);
        const minimalDriver = ceilDivideOrNull(biaya * SCALE, mitraPerDriver * tenor);

        return {
            kelas,
            setoran_harian: setoranHarian,
            jumlah_driver_aktif: jumlahDriverAktif,

            laba_kotor: Number(kotor),
            porsi_penyedia: roundDivide(kotor * bobotPenyedia, SCALE),
            laba_bersih: roundDivide(kotor * bobotBersih, SCALE),
            bagian_mitra: roundDivide(mitraPerDriver, SCALE),
            bagian_antaraya: roundDivide(kotor * bobotAntaraya, SCALE),

            // Nilai bulanan / hari_operasional = setoran x bobot.
            laba_kotor_harian: setoranHarian,
            porsi_penyedia_harian: roundDivide(setoran * bobotPenyedia, SCALE),
            laba_bersih_harian: roundDivide(setoran * bobotBersih, SCALE),
            bagian_mitra_harian: roundDivide(setoran * bobotMitra, SCALE),
            bagian_antaraya_harian: roundDivide(setoran * bobotAntaraya, SCALE),

            pendapatan_mitra_bulanan: roundDivide(mitraSemuaDriver, SCALE),
            estimasi_bep_bulan: bep,
            bep_dalam_tenor: bep !== null && bep <= settings.tenor_bulan,
            minimal_driver_bep_dalam_tenor: minimalDriver === null ? null : Math.max(1, minimalDriver),
            total_selama_tenor: roundDivide(mitraSemuaDriver * tenor, SCALE),

            persen_antaraya: percent((PERCENT_SCALE - mitra) * PERCENT_SCALE),
            persen_efektif_penyedia: percent(bobotPenyedia),
            persen_efektif_mitra: percent(bobotMitra),
            persen_efektif_antaraya: percent(bobotAntaraya),
        };
    }

    return {
        calculate,
        setoranAcuan(kelas) {
            assertKelas(kelas);

            return settings[`setoran_${kelas}_acuan`];
        },
        kuotaUnit: settings.kuota_unit,
        tenorBulan: settings.tenor_bulan,
    };
}
