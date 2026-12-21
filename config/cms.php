<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA CMS — Struktur Halaman & Section
|--------------------------------------------------------------------------
|
| Satu-satunya sumber struktur halaman dan section (CLAUDE.md 5A).
| CmsStructureSeeder membaca array ini untuk membuat baris `pages` dan
| `page_sections` yang belum ada; urutan section = urutan di sini.
|
| Hanya identitas struktural. Teks bawaan ada di config/content/{slug}.php,
| konten admin di `page_sections.content` (JSON).
|
| Opsi section:
| - is_active : false bila section awalnya disembunyikan (default true)
| - repeaters : batas jumlah item tiap daftar, dipakai form & validasi
|
| Halaman bisa disunting di admin setelah presenter dan Form Request-nya
| ada (App\Support\CmsPages), dan tampil di menu setelah route-nya ada.
|
*/

$closingCta = ['name' => 'CTA Penutup'];
$pageHeader = ['name' => 'Header Halaman'];

return [
    'pages' => [
        'home' => [
            'name' => 'Beranda',
            'route_name' => 'home',
            'sections' => [
                'hero' => ['name' => 'Banner Utama'],
                'key-figures' => ['name' => 'Angka Penting'],
                'advantages' => ['name' => 'Kartu Keunggulan', 'repeaters' => ['items' => ['min' => 1, 'max' => 8]]],
                'why-electric' => ['name' => 'Mengapa Motor Listrik', 'repeaters' => ['rows' => ['min' => 1, 'max' => 8]]],
                'partnership-summary' => ['name' => 'Ringkasan Struktur Kemitraan'],
                // Nonaktif sampai klien mengonfirmasi izin logo (CLAUDE.md bagian 7 no. 9).
                'ecosystem' => [
                    'name' => 'Ekosistem Aplikator & Merek Motor',
                    'is_active' => false,
                    'repeaters' => ['apps' => ['min' => 0, 'max' => 10], 'brands' => ['min' => 0, 'max' => 10]],
                ],
                'closing-cta' => $closingCta,
            ],
        ],
        'about' => [
            'name' => 'Tentang Kami',
            'route_name' => 'about',
            'sections' => [
                'page-header' => $pageHeader,
                'program-profile' => ['name' => 'Profil Program'],
                // Maksimal 4: Penyedia Motor bisa ditambahkan setelah klien memastikannya (CLAUDE.md bagian 7 no. 6).
                'ecosystem-roles' => ['name' => 'Peran dalam Ekosistem', 'repeaters' => ['items' => ['min' => 3, 'max' => 4]]],
                'vision-pillars' => ['name' => 'Visi & Pilar Utama', 'repeaters' => ['items' => ['min' => 1, 'max' => 8]]],
                'closing-cta' => $closingCta,
            ],
        ],
        'schemes' => [
            'name' => 'Skema & Simulasi',
            'route_name' => 'schemes',
            'sections' => [
                'page-header' => $pageHeader,
                // Tepat setelah header: kartunya menindih tepi bawah header.
                'calculator' => ['name' => 'Kalkulator Simulasi'],
                'partnership-structure' => ['name' => 'Struktur Kemitraan & Kuota'],
                'driver-earnings' => ['name' => 'Gambaran Penghasilan Driver', 'repeaters' => ['rows' => ['min' => 1, 'max' => 6]]],
                'disclaimer' => ['name' => 'Disclaimer Simulasi'],
                'battery-bi-checking' => ['name' => 'Skema Baterai & BI Checking'],
                'closing-cta' => $closingCta,
            ],
        ],
        'fleet' => [
            'name' => 'Pilihan Armada',
            'route_name' => 'fleet',
            'sections' => [
                'page-header' => $pageHeader,
                'classes' => ['name' => 'Kelas Motor', 'repeaters' => ['items' => ['min' => 1, 'max' => 6]]],
                'visual-disclaimer' => ['name' => 'Keterangan Visual', 'is_active' => false],
                'why-electric-fleet' => ['name' => 'Keunggulan Armada Motor Listrik', 'repeaters' => ['items' => ['min' => 1, 'max' => 8]]],
                'closing-cta' => $closingCta,
            ],
        ],
        'how-it-works' => [
            'name' => 'Cara Kerja',
            'route_name' => 'how-it-works',
            'sections' => [
                'page-header' => $pageHeader,
                // Tepat 5: judul dan tata letaknya memang "5 langkah".
                'partnership-steps' => ['name' => 'Langkah Kemitraan', 'repeaters' => ['items' => ['min' => 5, 'max' => 5]]],
                'service-coverage' => ['name' => 'Cakupan Layanan & Transparansi', 'repeaters' => ['items' => ['min' => 1, 'max' => 6]]],
                'closing-cta' => $closingCta,
            ],
        ],
        'faq-legal' => [
            'name' => 'FAQ & Legalitas',
            'route_name' => 'faq-legal',
            'sections' => [
                'page-header' => $pageHeader,
                'faq' => ['name' => 'Pertanyaan & Jawaban', 'repeaters' => ['items' => ['min' => 1, 'max' => 30]]],
                // Nonaktif sampai klien mengirim dokumen (CLAUDE.md bagian 7 no. 11).
                'legal-documents' => ['name' => 'Dokumen Legalitas', 'is_active' => false, 'repeaters' => ['items' => ['min' => 0, 'max' => 12]]],
                'general-disclaimer' => ['name' => 'Disclaimer Umum', 'is_active' => false],
            ],
        ],
        'disclaimer' => [
            'name' => 'Syarat & Disclaimer',
            'route_name' => 'disclaimer',
            'sections' => [
                'content' => ['name' => 'Isi Syarat & Disclaimer'],
            ],
        ],
        'privacy' => [
            'name' => 'Kebijakan Privasi',
            'route_name' => 'privacy',
            'sections' => [
                'content' => ['name' => 'Isi Kebijakan Privasi'],
            ],
        ],
    ],

    /*
    |----------------------------------------------------------------------
    | Navigasi publik: route name => label, sesuai urutan menu (CLAUDE.md
    | bagian 5 & 5A). PublicNavigation melewati route yang belum terdaftar.
    |----------------------------------------------------------------------
    */
    'navigation' => [
        'main' => [
            'home' => 'Beranda',
            'about' => 'Tentang Kami',
            'schemes' => 'Skema & Simulasi',
            'fleet' => 'Pilihan Armada',
            'how-it-works' => 'Cara Kerja',
            'faq-legal' => 'FAQ & Legalitas',
        ],
        'legal' => [
            'disclaimer' => 'Syarat & Disclaimer',
            'privacy' => 'Kebijakan Privasi',
        ],
    ],

    /*
    |----------------------------------------------------------------------
    | Ikon Lucide yang boleh dipilih admin untuk kartu: nama file => label.
    | Setiap nama wajib ada di ICONS pada scripts/copy-assets.mjs.
    |----------------------------------------------------------------------
    */
    'icons' => [
        'handshake' => 'Jabat tangan',
        'users' => 'Orang banyak',
        'user-round-check' => 'Orang terverifikasi',
        'bike' => 'Motor / sepeda',
        'battery-charging' => 'Baterai',
        'zap' => 'Listrik',
        'fuel' => 'Bahan bakar',
        'wrench' => 'Perawatan',
        'percent' => 'Persentase',
        'hand-coins' => 'Bagi hasil',
        'wallet' => 'Dompet',
        'smartphone' => 'Aplikasi',
        'package' => 'Paket',
        'utensils' => 'Makanan',
        'route' => 'Rute',
        'shield-check' => 'Perlindungan',
        'badge-check' => 'Tanda sah',
        'calendar-days' => 'Kalender',
        'file-text' => 'Dokumen',
        'calculator' => 'Kalkulator',
    ],
];
