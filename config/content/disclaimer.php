<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA — Konten bawaan Syarat & Disclaimer
|--------------------------------------------------------------------------
|
| Gabungan disclaimer dari dokumen struktur website v2 dan deck klien.
| `body` memakai Markdown (App\Support\LongText): ## judul, ### sub-judul,
| - daftar.
|
| Tidak dimuat: kalimat deck "besaran biaya kemitraan yang menyesuaikan
| permintaan dan skema", karena bertentangan dengan biaya kemitraan tetap
| di halaman lain dan masih menunggu klien (CLAUDE.md bagian 7 no. 5).
|
*/

return [
    'sections' => [
        'content' => [
            'title' => 'Syarat & Disclaimer',
            'subtitle' => 'Ketentuan mengenai visual, tipe motor, dan angka yang ditampilkan di website ANTARAYA.',
            'body' => <<<'MARKDOWN'
## Ilustrasi dan visual

Gambar pada website ini merupakan ilustrasi, dan sebagian dibuat dengan bantuan AI.

## Tipe dan merek motor listrik

Spesifikasi tipe dan merek motor listrik dibuat general dan opsional agar fleksibel menyesuaikan:

- ketersediaan pasokan pabrikan;
- jaringan pengisian atau penukaran baterai di kota operasional;
- pilihan paket mitra.

Tipe, merek, dan jenis motor listrik mengikuti permintaan driver melalui perwakilan mitra.

## Angka simulasi dan proyeksi

### Simulasi pembagian hasil

Seluruh angka dan hasil perhitungan dalam simulasi bersifat estimasi. Realisasi aktual dapat bervariasi mengikuti skema yang dipilih serta kondisi operasional di lapangan.

Simulasi mengacu pada persentase pembagian. Realisasi nominal bergantung pada harga motor pilihan driver, tenor sesuai persetujuan leasing, serta jumlah hari kalender bulan berjalan.

### Gambaran penghasilan driver

Angka setoran, pendapatan kotor, dan pendapatan bersih driver bersifat estimasi. Realisasi aktual dapat bervariasi mengikuti skema yang dipilih serta kondisi operasional di lapangan.

## Persentase pembagian hasil

Seluruh angka persentase pembagian hasil tidak bersifat tetap, dan sewaktu-waktu dapat berubah mengikuti kebijakan dan program promosi dari perusahaan.

## Logo dan merek pihak ketiga

Nama, logo, dan merek aplikator maupun motor listrik yang disebut di website ini adalah milik pemiliknya masing-masing.
MARKDOWN,
        ],
    ],
];
