<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA — Konten bawaan FAQ & Legalitas
|--------------------------------------------------------------------------
|
| Dipakai selama admin belum mengubah section. Pertanyaan dari dokumen
| struktur website v2; klien belum memberi jawabannya.
|
| DRAF JAWABAN, PERLU KONFIRMASI KLIEN: setiap jawaban hanya memakai fakta
| dari dokumen struktur dan deck klien. Hal yang belum pasti (CLAUDE.md
| bagian 7) dijawab "menyesuaikan ketentuan perusahaan, silakan konsultasi
| via WhatsApp".
|
*/

return [
    'sections' => [
        'page-header' => [
            'eyebrow' => 'FAQ & Legalitas',
            'title' => 'Pertanyaan yang sering diajukan & legalitas',
            'subtitle' => 'Jawaban singkat mengenai peran para pihak, biaya kemitraan, skema baterai, BI Checking, dan pembagian hasil.',
            'image' => ['media_id' => null, 'alt' => null, 'path' => null],
        ],

        'faq' => [
            'eyebrow' => 'FAQ',
            'title' => 'Pertanyaan yang sering diajukan',
            'subtitle' => null,
            'items' => [
                [
                    // Draf jawaban, perlu konfirmasi klien. Identitas Penyedia Motor belum pasti (bagian 7 no. 6).
                    'question' => 'Apa peran masing-masing pihak dalam ekosistem ANTARAYA (Penyedia Motor, ANTARAYA, Mitra, dan Driver)?',
                    'answer' => "ANTARAYA memfasilitasi mitra untuk memulai bisnis armada motor listrik.\nMitra mengajukan kerja sama dengan ANTARAYA dan mencari driver sesuai kuota ({kuota_unit}).\nDriver menjalankan operasional harian di aplikasi dan menyetor setoran harian.\nPenyedia Motor menerima porsi {persen_penyedia_motor} dari setoran untuk operasional/unit. Rincian mengenai Penyedia Motor menyesuaikan ketentuan perusahaan, silakan konsultasi via WhatsApp.",
                ],
                [
                    // Draf jawaban, perlu konfirmasi klien. Cara pelunasan setelah DP belum pasti (bagian 7 no. 5).
                    'question' => 'Berapa biaya kemitraan awal, DP, dan berapa maksimal kuota unit motor listrik yang didapat Mitra?',
                    'answer' => "Biaya kemitraan adalah {biaya_kemitraan} dengan DP {dp_kemitraan}, untuk masa kemitraan {masa_kemitraan} dan kuota hingga {kuota_unit} motor listrik.\nWaktu dan cara pelunasan sisa biaya setelah DP menyesuaikan ketentuan perusahaan, silakan konsultasi via WhatsApp.",
                ],
                [
                    // Draf jawaban, perlu konfirmasi klien. Biaya sewa baterai tidak disebut di dokumen maupun deck.
                    'question' => 'Bagaimana mekanisme sewa baterai terpisah selama masa cicilan dan setelah motor lunas?',
                    'answer' => "Selama masa cicilan, driver mencicil motor tanpa baterai, dan baterai disediakan perusahaan melalui skema sewa hingga cicilan lunas.\nSetelah tenor selesai dan motor menjadi milik driver, pengelolaan baterai menjadi tanggung jawab driver.\nBesaran biaya sewa baterai menyesuaikan ketentuan perusahaan, silakan konsultasi via WhatsApp.",
                ],
                [
                    // Draf jawaban, perlu konfirmasi klien. Nominal biaya tambahan belum ada (bagian 7 no. 8).
                    'question' => 'Bagaimana solusi jika calon Driver yang diajukan Mitra tidak lolos BI Checking (COL-5)?',
                    'answer' => "Jika calon driver lolos BI Checking, unit diproses atas nama driver. Jika tidak lolos (kategori COL-5), unit diproses atas nama Perusahaan ANTARAYA di awal, dan penggunaan nama perusahaan dikenakan biaya tambahan.\nBesaran biaya tambahan menyesuaikan ketentuan perusahaan, silakan konsultasi via WhatsApp.",
                ],
                [
                    // Draf jawaban, perlu konfirmasi klien.
                    'question' => 'Bagaimana perhitungan akumulasi setoran harian driver hingga pembagian hasil {persen_mitra} : {persen_antaraya} antara ANTARAYA dan Mitra?',
                    'answer' => "Setoran harian driver diakumulasikan setiap bulan sesuai jumlah hari operasional (acuan {hari_operasional} per bulan, menyesuaikan hari bulan berjalan).\nDari total setoran, {persen_penyedia_motor} menjadi porsi penyedia motor/operasional. Sisanya adalah laba bersih, yang dibagi {persen_mitra} untuk Mitra dan {persen_antaraya} untuk ANTARAYA.\nContoh perhitungannya dapat dicoba di kalkulator pada halaman Skema & Simulasi. Seluruh hasil simulasi bersifat estimasi.",
                ],
            ],
        ],

        // Nonaktif sampai klien mengirim dokumen (config/cms.php, CLAUDE.md bagian 7 no. 11).
        'legal-documents' => [
            'eyebrow' => 'Legalitas',
            'title' => 'Dokumen legalitas perusahaan',
            'subtitle' => null,
            'file_label' => 'Lihat dokumen',
            'items' => [],
        ],

        'general-disclaimer' => [
            'title' => 'Disclaimer umum',
            'text' => 'Visual pada website ini merupakan ilustrasi. Tipe dan merek motor listrik bersifat general dan opsional, menyesuaikan ketersediaan. Seluruh angka simulasi dan proyeksi bersifat estimasi; realisasi aktual dapat bervariasi mengikuti skema yang dipilih serta kondisi operasional di lapangan. Persentase pembagian hasil dapat berubah mengikuti kebijakan perusahaan.',
        ],
    ],
];
