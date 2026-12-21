<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA — Konten bawaan Skema & Simulasi
|--------------------------------------------------------------------------
|
| Dipakai selama admin belum mengubah section. Sumber: dokumen struktur
| website v2 dari klien, halaman "Skema & Simulasi Kemitraan". Angka
| kemitraan selalu placeholder; hasil simulasi dihitung
| PartnershipCalculator (SchemesPresenter), tidak pernah ditulis di sini.
|
*/

return [
    'sections' => [
        'page-header' => [
            'eyebrow' => 'Skema & Simulasi',
            'title' => 'Skema & kuota kemitraan {masa_kemitraan} dengan pembagian hasil transparan {persen_mitra} : {persen_antaraya}',
            'subtitle' => 'Biaya kemitraan {biaya_kemitraan} (DP {dp_kemitraan}) untuk kuota hingga {kuota_unit} motor listrik baru dengan formula pembagian setoran harian yang jelas dan terukur.',
            'image' => ['media_id' => null, 'alt' => null, 'path' => null],
        ],

        'partnership-structure' => [
            'eyebrow' => 'Skema tunggal',
            'title' => 'Skema baterai, tenor & pembagian setoran',
            'subtitle' => null,
            'fee_label' => 'Biaya kemitraan',
            'down_payment_label' => 'DP biaya kemitraan, sekali di awal',
            'quota_label' => 'Kuota motor listrik baru / driver per kemitraan',
            'term_label' => 'Masa kemitraan',
            'battery_title' => 'Skema baterai terpisah & tenor',
            'battery_text' => 'Driver mencicil motor tanpa baterai (DP Rp0) dengan tenor menyesuaikan harga motor pilihan driver serta persetujuan pihak leasing (simulasi acuan tenor {tenor_bulan}). Baterai disediakan perusahaan melalui skema sewa hingga cicilan lunas.',
            'distribution_title' => 'Pembagian setoran driver',
            'provider_label' => 'Penyedia motor / operasional',
            'antaraya_label' => 'ANTARAYA',
            'mitra_label' => 'Mitra',
        ],

        'calculator' => [
            'eyebrow' => 'Kalkulator interaktif',
            'title' => 'Simulasi pembagian hasil dalam ekosistem ANTARAYA',
            'subtitle' => 'Pilih kelas motor, setoran harian, dan jumlah driver aktif untuk melihat estimasi bagian mitra.',
            'days_note' => 'Menyesuaikan jumlah hari bulan berjalan.',
            'disclaimer' => 'Hasil simulasi adalah estimasi, bukan jaminan pendapatan. Realisasi bergantung pada harga motor pilihan driver, persetujuan leasing, dan jumlah hari operasional.',
            'whatsapp_label' => 'Diskusikan simulasi ini',
            // [kelas], [setoran], [driver], [pendapatan] diganti hasil simulasi yang sedang tampil.
            'whatsapp_message' => 'Halo ANTARAYA, saya ingin mendiskusikan simulasi kemitraan: kelas [kelas], setoran [setoran]/hari, [driver] aktif, estimasi bagian mitra [pendapatan]/bulan. Mohon informasi lebih lanjut.',
        ],

        // Pendapatan kotor & bersih: menunggu konfirmasi klien, CLAUDE.md
        // bagian 7 no. 3 (dokumen struktur dan deck berbeda; ini angka
        // dokumen struktur). Rentang setoran diambil dari settings.
        'driver-earnings' => [
            'eyebrow' => 'Untuk driver',
            'title' => 'Gambaran penghasilan bersih driver (tanpa DP)',
            'subtitle' => null,
            'class_label' => 'Kelas motor',
            'deposit_label' => 'Gambaran setoran / hari',
            'gross_label' => 'Asumsi pendapatan kotor / hari',
            'net_label' => 'Estimasi pendapatan bersih / hari',
            'rows' => [
                ['class' => 'swap', 'gross' => 'Rp180.000', 'net' => 'Rp75.000 - Rp80.000'],
                ['class' => 'baas', 'gross' => 'Rp200.000', 'net' => 'Rp85.000 - Rp90.000'],
                ['class' => 'maxi', 'gross' => 'Rp220.000', 'net' => 'Rp95.000 - Rp100.000'],
            ],
            'note' => 'Angka merupakan estimasi. Pendapatan sebenarnya bergantung pada jumlah order, jam kerja, dan kondisi di lapangan.',
        ],

        'disclaimer' => [
            'title' => 'Catatan simulasi',
            'text' => 'Simulasi mengacu pada persentase pembagian, dan realisasi nominal bergantung pada harga motor pilihan driver, tenor sesuai persetujuan leasing, serta jumlah hari kalender bulan berjalan.',
        ],

        'battery-bi-checking' => [
            'eyebrow' => 'Baterai & persetujuan',
            'title' => 'Skema baterai terpisah & solusi BI Checking driver',
            'subtitle' => null,
            'battery_title' => 'Baterai sewa terpisah',
            'battery_text' => 'Driver mencicil motor tanpa baterai, baterai disediakan perusahaan hingga cicilan lunas. Setelah tenor selesai dan unit lunas menjadi milik driver, pengelolaan baterai menjadi tanggung jawab driver.',
            'bi_title' => 'Solusi BI Checking',
            'bi_text' => 'Bila lolos BI Checking, unit diproses atas nama Driver. Jika tidak lolos (kategori COL-5), unit diproses atas nama perusahaan di awal dengan biaya tambahan penggunaan nama perusahaan.',
            'fee_label' => 'Biaya tambahan',
            // Tampil selama {biaya_bi_checking} belum diisi di Pengaturan Website.
            'fee_empty_text' => 'Menyesuaikan ketentuan administrasi perusahaan',
        ],

        'closing-cta' => [
            'eyebrow' => 'SIAP MEMULAI?',
            'title' => 'Siap memulai kemitraan armada motor listrik?',
            'subtitle' => 'Diskusikan skema, simulasi, dan kuota {kuota_unit} bersama tim ANTARAYA.',
            'cta' => ['label' => 'Konsultasi Gratis', 'type' => 'whatsapp', 'target' => null, 'audience' => 'mitra', 'message' => null],
        ],
    ],
];
