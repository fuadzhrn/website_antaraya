<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA — Konten bawaan Tentang Kami
|--------------------------------------------------------------------------
|
| Dipakai selama admin belum mengubah section. Sumber: dokumen struktur
| website v2 dari klien, halaman "Tentang Kami", dan deck program
| (proposisi nilai). Angka kemitraan selalu placeholder.
|
*/

return [
    'sections' => [
        'page-header' => [
            'eyebrow' => 'Tentang Kami',
            'title' => 'Profil program & ekosistem armada motor listrik baru',
            'subtitle' => 'PT Jalur Arah Nusantara memberikan solusi melalui kemitraan ANTARAYA di segmen kendaraan roda dua listrik untuk menjawab tingginya kebutuhan mobilitas dan pengiriman perkotaan.',
            'image' => ['media_id' => null, 'alt' => 'Ilustrasi calon mitra berdiskusi mengenai kemitraan armada motor listrik', 'path' => 'assets/images/fleet/mitra-diskusi.webp'],
        ],

        'program-profile' => [
            'eyebrow' => 'Profil program',
            'title' => 'ANTARAYA, Jalur Mitra Dapat Armada',
            'text' => 'ANTARAYA (Jalur Mitra Dapat Armada) adalah kemitraan dari PT Jalur Arah Nusantara di segmen kendaraan roda dua listrik. Program ini dirancang agar mitra dapat memiliki bisnis transportasi dan pengiriman dengan motor listrik produktif tanpa harus mengemudi ataupun mengelola operasional harian sendiri.',
            'value_title' => 'Menjawab dua masalah utama mobilitas',
            'mitra_title' => 'Solusi bagi Mitra',
            'mitra_text' => 'Memiliki bisnis armada hingga {kuota_unit} motor listrik dengan biaya kemitraan {biaya_kemitraan} dan DP {dp_kemitraan} untuk masa kemitraan {masa_kemitraan}.',
            'driver_title' => 'Solusi bagi Driver',
            'driver_text' => 'Memiliki motor listrik baru tanpa DP dengan setoran harian ringan hingga lunas dan menjadi milik driver sepenuhnya.',
        ],

        'ecosystem-roles' => [
            'eyebrow' => 'Arsitektur kemitraan',
            'title' => 'Sinergi 3 pihak dalam ekosistem ANTARAYA',
            'subtitle' => null,
            // Tiga pihak sesuai dokumen. Penyedia Motor menunggu klien (CLAUDE.md bagian 7 no. 6).
            'items' => [
                [
                    'icon' => 'handshake',
                    'title' => 'ANTARAYA',
                    'text' => 'Pihak yang memfasilitasi mitra untuk memulai bisnis motor listrik.',
                ],
                [
                    'icon' => 'users',
                    'title' => 'Mitra',
                    'text' => 'Pihak yang mengajukan kerja sama dengan ANTARAYA, dan mencari driver sesuai kuota mitra ({kuota_unit}).',
                ],
                [
                    'icon' => 'bike',
                    'title' => 'Driver',
                    'text' => 'Ujung tombak bisnis kemitraan yang menjalankan operasional harian di aplikasi.',
                ],
            ],
        ],

        'vision-pillars' => [
            'eyebrow' => 'Visi ekosistem',
            'title' => 'Visi & pilar utama',
            'vision' => 'Menciptakan sinergi bisnis armada motor listrik baru yang produktif, transparan, dan saling menguntungkan antara Penyedia Motor, Perusahaan ANTARAYA, Mitra, dan Driver.',
            'items' => [
                [
                    'icon' => 'handshake',
                    'title' => 'Solusi bisnis armada bagi Mitra',
                    'text' => 'Membuka akses kepemilikan bisnis hingga {kuota_unit} motor listrik baru untuk masa kemitraan {masa_kemitraan}.',
                ],
                [
                    'icon' => 'bike',
                    'title' => 'Solusi kepemilikan motor bagi Driver',
                    'text' => 'Membantu driver memiliki motor listrik baru tanpa DP melalui setoran harian ringan hingga lunas menjadi hak milik driver.',
                ],
                [
                    'icon' => 'battery-charging',
                    'title' => 'Skema baterai sewa terpisah yang ringan',
                    'text' => 'Driver hanya mencicil unit motor tanpa baterai selama tenor, sementara baterai disediakan perusahaan hingga cicilan lunas.',
                ],
                [
                    'icon' => 'smartphone',
                    'title' => 'Integrasi sumber order berkelanjutan',
                    'text' => 'Menghubungkan seluruh unit dengan aplikasi Grab, Gojek, Maxim, dan Lalamove.',
                ],
            ],
        ],

        'closing-cta' => [
            'eyebrow' => null,
            'title' => 'Mari berkenalan dan diskusikan kemitraan Anda',
            'subtitle' => 'Tim ANTARAYA siap menjelaskan program, peran Mitra, dan langkah memulainya.',
            'cta' => ['label' => 'Konsultasi Gratis', 'type' => 'whatsapp', 'target' => null, 'audience' => 'mitra', 'message' => null],
        ],
    ],
];
