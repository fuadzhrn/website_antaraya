<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA CMS — Struktur Halaman & Section
|--------------------------------------------------------------------------
|
| Satu-satunya sumber struktur halaman dan section untuk Custom Structured
| CMS. CmsStructureSeeder membaca array ini untuk membuat/menyinkronkan
| baris `pages` dan `page_sections`.
|
| File ini BUKAN tempat menyimpan konten (teks/gambar/CTA) — hanya
| identitas struktural (nama, slug, route, urutan section). Konten
| disimpan di kolom `page_sections.content` (JSON).
|
| Saat ini hanya Beranda (placeholder, tanpa section). Halaman dan section
| ANTARAYA ditambahkan di tahap berikutnya.
|
*/

return [
    'pages' => [
        'home' => [
            'name' => 'Beranda',
            'slug' => 'home',
            'route_name' => 'home',
            'status' => 'active',
            'sections' => [],
        ],
    ],

    /*
    |----------------------------------------------------------------------
    | Navigasi publik: route name => label, sesuai urutan menu (CLAUDE.md
    | bagian 5 & 5A). Terpisah dari 'pages' karena berisi juga halaman yang
    | belum dibuat; PublicNavigation melewati route yang belum terdaftar.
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
    | Site settings — hanya daftar key valid (group.key) yang boleh
    | disimpan di tabel `site_settings`. SiteSettingSeeder membaca daftar
    | ini untuk membuat baris kosong (value = null) bila belum ada.
    | Value sebenarnya diisi admin lewat PROMPT 16 (Pengaturan Website).
    |----------------------------------------------------------------------
    */
    'settings' => [
        'brand' => [
            'logo_horizontal' => 'media',
            'logo_on_dark' => 'media',
            'favicon' => 'media',
            'tagline' => 'text',
        ],
        'contact' => [
            'whatsapp' => 'phone',
            'email' => 'email',
            'address' => 'textarea',
            'business_hours' => 'text',
        ],
        'footer' => [
            'description' => 'textarea',
        ],
        'social' => [
            'instagram' => 'url',
        ],
    ],
];
