/*
 * ANTARAYA — UI kalkulator Skema & Simulasi.
 *
 * Tidak berisi rumus: semua hitungan dari partnership-calculator.js, dengan
 * settings yang dikirim server (@json). Server sudah merender hasil awal
 * (termasuk dari ?kelas=&setoran=&driver=), jadi file ini hanya memperbarui
 * tampilan saat input berubah.
 */

const root = document.querySelector('[data-calculator]');

if (root) {
    // URL modul membawa ?v= dari asset_v(), jadi tidak bisa import statis.
    import(root.dataset.module).then(({ createPartnershipCalculator }) => init(createPartnershipCalculator));
}

function init(createPartnershipCalculator) {
    const config = JSON.parse(root.querySelector('[data-calculator-config]').textContent);
    const calculator = createPartnershipCalculator(config.settings);

    const form = root.querySelector('form');
    const deposit = root.querySelector('#calc-setoran');
    const driver = root.querySelector('#calc-driver');
    const driverNumber = root.querySelector('#calc-driver-number');
    const whatsapp = root.querySelector('[data-calculator-whatsapp]');
    const output = (name) => root.querySelector(`[data-output="${name}"]`);

    const number = new Intl.NumberFormat('id-ID');
    const rupiah = (value) => `Rp${number.format(value)}`;

    // Teks sama dengan PartnershipSettingsService::bepText().
    function bepText(result) {
        if (result.bep_dalam_tenor) {
            return { bep: `${number.format(result.estimasi_bep_bulan)} bulan`, minimal: '' };
        }

        const minimal = result.minimal_driver_bep_dalam_tenor;
        const overQuota = minimal > calculator.kuotaUnit ? ` (melebihi kuota ${calculator.kuotaUnit} unit)` : '';

        return {
            bep: `Belum tercapai dalam masa tenor ${calculator.tenorBulan} bulan`,
            minimal: minimal === null ? '' : `Minimal ${minimal} driver aktif untuk BEP dalam masa tenor${overQuota}`,
        };
    }

    function render() {
        const kelas = form.elements.kelas.value;
        const result = calculator.calculate(kelas, Number(deposit.value), Number(driver.value));
        const { bep, minimal } = bepText(result);

        root.querySelectorAll('[data-money]').forEach((element) => {
            element.textContent = rupiah(result[element.dataset.money]);
        });

        output('driver').textContent = result.jumlah_driver_aktif;
        output('bep').textContent = bep;
        output('minimal').textContent = minimal;
        output('minimal').hidden = minimal === '';
        deposit.setAttribute('aria-valuetext', rupiah(result.setoran_harian));

        // Tombol tidak ada bila nomor WhatsApp belum diisi.
        if (whatsapp) {
            const message = config.messageTemplate
                .replaceAll('[kelas]', config.classes[kelas].label)
                .replaceAll('[setoran]', rupiah(result.setoran_harian))
                .replaceAll('[driver]', `${result.jumlah_driver_aktif} driver`)
                .replaceAll('[pendapatan]', rupiah(result.pendapatan_mitra_bulanan));

            whatsapp.href = `${whatsapp.href.split('?')[0]}?text=${encodeURIComponent(message)}`;
        }

        return { kelas, result, bep, minimal };
    }

    // Ditunda agar pembaca layar tidak membaca setiap langkah slider, dan
    // agar history.replaceState tidak dipanggil terlalu sering.
    let timer;

    function announceAndShare({ kelas, result, bep, minimal }) {
        clearTimeout(timer);
        timer = setTimeout(() => {
            output('summary').textContent = `Pendapatan mitra ${rupiah(result.pendapatan_mitra_bulanan)} per bulan untuk ${result.jumlah_driver_aktif} driver aktif. Estimasi BEP: ${bep}. ${minimal}`;

            const url = new URL(window.location.href);
            url.searchParams.set('kelas', kelas);
            url.searchParams.set('setoran', result.setoran_harian);
            url.searchParams.set('driver', result.jumlah_driver_aktif);
            window.history.replaceState(window.history.state, '', url);
        }, 400);
    }

    const update = () => announceAndShare(render());

    form.addEventListener('change', (event) => {
        if (event.target.name !== 'kelas') {
            return;
        }

        const { min, max, step, default: reference } = config.classes[event.target.value];

        // Batas dulu, baru nilai: browser memotong nilai ke batas yang berlaku.
        Object.assign(deposit, { min, max, step });
        deposit.value = reference;
        update();
    });

    deposit.addEventListener('input', update);

    driver.addEventListener('input', () => {
        driverNumber.value = driver.value;
        update();
    });

    // Saat mengetik, angka di luar batas ditunggu sampai valid; saat selesai
    // mengetik, dikembalikan ke nilai yang sah.
    driverNumber.addEventListener('input', () => {
        const value = Number(driverNumber.value);

        if (Number.isInteger(value) && value >= 1 && value <= calculator.kuotaUnit) {
            driver.value = value;
            update();
        }
    });

    driverNumber.addEventListener('change', () => {
        const value = Math.round(Number(driverNumber.value)) || config.defaultDriver;

        driver.value = Math.min(Math.max(value, 1), calculator.kuotaUnit);
        driverNumber.value = driver.value;
        update();
    });

    form.addEventListener('submit', (event) => event.preventDefault());

    driverNumber.disabled = false;
    driverNumber.value = driver.value;
    render();
}
