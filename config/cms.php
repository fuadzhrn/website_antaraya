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
| Tahap 1: hanya Beranda (placeholder, tanpa section). Halaman dan section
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
