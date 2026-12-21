<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA — Konten bawaan Cara Kerja
|--------------------------------------------------------------------------
|
| Dipakai selama admin belum mengubah section. Sumber: dokumen struktur
| website v2 dari klien, halaman "Cara Kerja & Operasional". Angka
| kemitraan selalu placeholder (CLAUDE.md 5A "Teks dengan variabel").
|
*/

$image = fn (string $file, string $alt) => ['media_id' => null, 'alt' => $alt, 'path' => "assets/images/fleet/{$file}.webp"];

return [
    'sections' => [
        'page-header' => [
            'eyebrow' => 'Cara Kerja',
            'title' => 'Alur 5 langkah kemitraan ANTARAYA yang mudah & terstruktur',
            'subtitle' => 'Dari registrasi mitra, pendataan driver sesuai kuota {kuota_unit}, verifikasi BI Checking, serah terima motor baru tanpa DP beserta baterai sewa, hingga bagi hasil bulanan.',
            'image' => ['media_id' => null, 'alt' => null, 'path' => null],
        ],

        'partnership-steps' => [
            'eyebrow' => 'Alur kemitraan',
            'title' => '5 langkah alur kemitraan ANTARAYA',
            'subtitle' => null,
            'items' => [
                [
                    // Teks klien apa adanya; cara pelunasan menunggu klien (CLAUDE.md bagian 7 no. 5).
                    'title' => 'Registrasi Mitra',
                    'text' => 'Melunasi biaya kemitraan {biaya_kemitraan} (DP awal {dp_kemitraan}) untuk masa kemitraan {masa_kemitraan} dengan kuota {kuota_unit}.',
                ],
                [
                    'title' => 'Data Driver',
                    'text' => 'Mitra mencari dan mendaftarkan data calon Driver ke Perusahaan sesuai kuota mitra.',
                ],
                [
                    'title' => 'BI Checking',
                    'text' => 'Verifikasi leasing untuk penentuan tenor unit. Jika driver kategori COL-5, maka menggunakan nama perusahaan di awal.',
                ],
                [
                    'title' => 'Serah Terima',
                    'text' => 'Driver terima motor baru tanpa DP plus baterai sewa dari perusahaan.',
                ],
                [
                    'title' => 'Bagi Hasil',
                    'text' => 'Setoran harian driver ({setoran_swap_min} - {setoran_maxi_max}/hari) diakumulasikan sesuai hari bulan berjalan dan dibagi hasil {persen_mitra} : {persen_antaraya} setiap bulan.',
                ],
            ],
        ],

        'service-coverage' => [
            'eyebrow' => 'Cakupan layanan',
            'title' => 'Tiga layanan & sumber order berkelanjutan',
            'subtitle' => null,
            'items' => [
                [
                    'title' => 'Ride-Hailing Penumpang',
                    'text' => 'Layanan antar penumpang via aplikasi Grab, Gojek, dan Maxim.',
                    'image' => $image('driver-penumpang', 'Ilustrasi driver motor listrik membonceng penumpang'),
                ],
                [
                    'title' => 'Pesan-Antar Makanan',
                    'text' => 'Prioritas order harian pada layanan pesan-antar makanan.',
                    'image' => $image('driver-pesan-antar-makanan', 'Ilustrasi driver motor listrik mengantar pesanan makanan'),
                ],
                [
                    'title' => 'Pengiriman Paket Instan',
                    'text' => 'Distribusi barang instan terhubung Lalamove dan aplikator lainnya.',
                    'image' => $image('driver-paket-instan', 'Ilustrasi driver motor listrik mengantar paket instan'),
                ],
            ],
            'transparency_title' => 'Transparansi akumulasi setoran & kepemilikan',
            'transparency_text' => 'Sistem pencatatan setoran harian terukur sesuai jumlah hari bulan berjalan hingga cicilan lunas dan motor menjadi milik penuh driver.',
        ],

        'closing-cta' => [
            'eyebrow' => 'SIAP MEMULAI?',
            'title' => 'Siap memulai langkah pertama?',
            'subtitle' => 'Tim ANTARAYA akan menjelaskan setiap langkah kemitraan, dari registrasi hingga bagi hasil.',
            'cta' => ['label' => 'Konsultasi Gratis', 'type' => 'whatsapp', 'target' => null, 'audience' => 'mitra', 'message' => null],
        ],
    ],
];
