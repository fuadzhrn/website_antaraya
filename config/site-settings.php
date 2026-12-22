<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA — Site Settings Definition
|--------------------------------------------------------------------------
|
| Satu-satunya sumber whitelist untuk key `site_settings` yang boleh
| dikelola admin. SiteSettingSeeder membaca ini untuk membuat baris
| kosong; UpdateSiteSettingsRequest & SiteSettingController membaca ini
| untuk validasi dan render form — admin TIDAK BISA menambah key bebas.
|
| Grup dengan 'workflow' => 'draft' (saat ini hanya `partnership`) TIDAK
| ikut form pengaturan biasa: nilainya disimpan sebagai draft dulu lalu
| dipublikasikan lewat PartnershipSettingsService.
|
*/

// Batas atas Rupiah. Bukan aturan bisnis: menjaga agar hitungan bilangan
// bulat PartnershipCalculator (PHP 64-bit) tidak pernah meluap.
$rupiahMax = 1_000_000_000;
$setoranMax = 1_000_000;

return [
    'groups' => [
        // Variabel kemitraan — CLAUDE.md bagian 6. Nama key = nama
        // placeholder pada teks CMS, mis. {biaya_kemitraan}.
        // 'format' menentukan pratinjau admin & tampilan di teks.
        'partnership' => [
            'label' => 'Kemitraan & Simulasi',
            'workflow' => 'draft',
            'sections' => [
                'kemitraan' => 'Kemitraan',
                'setoran' => 'Setoran per kelas motor',
                'bagi_hasil' => 'Bagi hasil',
                'kalkulator' => 'Kalkulator',
            ],
            'fields' => [
                'masa_kemitraan' => [
                    'label' => 'Masa kemitraan',
                    'section' => 'kemitraan',
                    'type' => 'number',
                    'format' => 'years',
                    'default' => 5,
                    'rules' => ['required', 'integer', 'between:1,50'],
                ],
                'biaya_kemitraan' => [
                    'label' => 'Biaya kemitraan',
                    'section' => 'kemitraan',
                    'type' => 'number',
                    'format' => 'rupiah',
                    'default' => 18_000_000,
                    'rules' => ['required', 'integer', 'min:0', 'max:'.$rupiahMax],
                ],
                'dp_kemitraan' => [
                    'label' => 'DP biaya kemitraan',
                    'section' => 'kemitraan',
                    'type' => 'number',
                    'format' => 'rupiah',
                    'default' => 7_500_000,
                    'rules' => ['required', 'integer', 'min:0', 'max:'.$rupiahMax],
                ],
                'kuota_unit' => [
                    'label' => 'Kuota unit/driver per kemitraan',
                    'section' => 'kemitraan',
                    'type' => 'number',
                    'format' => 'units',
                    'default' => 50,
                    'rules' => ['required', 'integer', 'between:1,500'],
                ],
                'biaya_bi_checking' => [
                    'label' => 'Biaya tambahan atas nama perusahaan (COL-5)',
                    'section' => 'kemitraan',
                    'type' => 'number',
                    'format' => 'rupiah',
                    'default' => null,
                    'empty_text' => 'menyesuaikan ketentuan',
                    'helper' => 'Boleh dikosongkan. Bila kosong, website menampilkan "menyesuaikan ketentuan".',
                    'rules' => ['nullable', 'integer', 'min:0', 'max:'.$rupiahMax],
                ],

                'setoran_swap_min' => [
                    'label' => 'SWAP / Komuter: setoran terendah per hari',
                    'section' => 'setoran',
                    'type' => 'number',
                    'format' => 'rupiah',
                    'default' => 50_000,
                    'rules' => ['required', 'integer', 'min:0', 'max:'.$setoranMax],
                ],
                'setoran_swap_max' => [
                    'label' => 'SWAP / Komuter: setoran tertinggi per hari',
                    'section' => 'setoran',
                    'type' => 'number',
                    'format' => 'rupiah',
                    'default' => 55_000,
                    'rules' => ['required', 'integer', 'min:0', 'max:'.$setoranMax],
                ],
                'setoran_swap_acuan' => [
                    'label' => 'SWAP / Komuter: setoran acuan kalkulator',
                    'section' => 'setoran',
                    'type' => 'number',
                    'format' => 'rupiah',
                    'default' => 50_000,
                    'rules' => ['required', 'integer', 'min:0', 'max:'.$setoranMax],
                ],
                'setoran_baas_min' => [
                    'label' => 'BaaS / Menengah: setoran terendah per hari',
                    'section' => 'setoran',
                    'type' => 'number',
                    'format' => 'rupiah',
                    'default' => 60_000,
                    'rules' => ['required', 'integer', 'min:0', 'max:'.$setoranMax],
                ],
                'setoran_baas_max' => [
                    'label' => 'BaaS / Menengah: setoran tertinggi per hari',
                    'section' => 'setoran',
                    'type' => 'number',
                    'format' => 'rupiah',
                    'default' => 65_000,
                    'rules' => ['required', 'integer', 'min:0', 'max:'.$setoranMax],
                ],
                'setoran_baas_acuan' => [
                    'label' => 'BaaS / Menengah: setoran acuan kalkulator',
                    'section' => 'setoran',
                    'type' => 'number',
                    'format' => 'rupiah',
                    'default' => 60_000,
                    'rules' => ['required', 'integer', 'min:0', 'max:'.$setoranMax],
                ],
                // 65.000 menunggu konfirmasi klien (CLAUDE.md bagian 7 no. 2).
                'setoran_maxi_min' => [
                    'label' => 'MAXI / Flagship: setoran terendah per hari',
                    'section' => 'setoran',
                    'type' => 'number',
                    'format' => 'rupiah',
                    'default' => 65_000,
                    'rules' => ['required', 'integer', 'min:0', 'max:'.$setoranMax],
                ],
                'setoran_maxi_max' => [
                    'label' => 'MAXI / Flagship: setoran tertinggi per hari',
                    'section' => 'setoran',
                    'type' => 'number',
                    'format' => 'rupiah',
                    'default' => 75_000,
                    'rules' => ['required', 'integer', 'min:0', 'max:'.$setoranMax],
                ],
                'setoran_maxi_acuan' => [
                    'label' => 'MAXI / Flagship: setoran acuan kalkulator',
                    'section' => 'setoran',
                    'type' => 'number',
                    'format' => 'rupiah',
                    'default' => 70_000,
                    'rules' => ['required', 'integer', 'min:0', 'max:'.$setoranMax],
                ],

                'persen_penyedia_motor' => [
                    'label' => 'Porsi penyedia motor/operasional (dari setoran)',
                    'section' => 'bagi_hasil',
                    'type' => 'number',
                    'format' => 'percentage',
                    'default' => 35,
                    'rules' => ['required', 'numeric', 'between:0,100', 'decimal:0,2'],
                ],
                'persen_mitra' => [
                    'label' => 'Bagi hasil mitra (dari laba bersih)',
                    'section' => 'bagi_hasil',
                    'type' => 'number',
                    'format' => 'percentage',
                    'default' => 50,
                    'helper' => 'Bagi hasil ANTARAYA dihitung otomatis: 100% dikurangi angka ini.',
                    'rules' => ['required', 'numeric', 'between:0,100', 'decimal:0,2'],
                ],

                'hari_operasional' => [
                    'label' => 'Hari operasional driver per bulan',
                    'section' => 'kalkulator',
                    'type' => 'number',
                    'format' => 'days',
                    'default' => 26,
                    'rules' => ['required', 'integer', 'between:1,31'],
                ],
                'tenor_bulan' => [
                    'label' => 'Tenor cicilan motor driver (acuan)',
                    'section' => 'kalkulator',
                    'type' => 'number',
                    'format' => 'months',
                    'default' => 18,
                    'rules' => ['required', 'integer', 'between:1,60'],
                ],
                'driver_aktif_default' => [
                    'label' => 'Jumlah driver aktif bawaan di kalkulator',
                    'section' => 'kalkulator',
                    'type' => 'number',
                    'format' => 'drivers',
                    'default' => 3,
                    'rules' => ['required', 'integer', 'between:1,500'],
                ],
            ],
        ],

        'brand' => [
            'label' => 'Identitas Brand',
            'fields' => [
                'name' => [
                    'label' => 'Nama Brand',
                    'type' => 'text',
                    'default' => 'ANTARAYA',
                    'rules' => ['nullable', 'string', 'max:100'],
                ],
                'tagline' => [
                    'label' => 'Tagline',
                    'type' => 'text',
                    'default' => 'Jalur Mitra Dapat Armada',
                    'rules' => ['nullable', 'string', 'max:180'],
                ],
                'logo_horizontal' => [
                    'label' => 'Logo Horizontal',
                    'type' => 'media',
                    'default' => null,
                    'rules' => ['nullable', 'integer', 'exists:media,id'],
                ],
                'logo_on_dark' => [
                    'label' => 'Logo pada Background Gelap',
                    'type' => 'media',
                    'default' => null,
                    'rules' => ['nullable', 'integer', 'exists:media,id'],
                ],
                'favicon' => [
                    'label' => 'Favicon',
                    'type' => 'media',
                    'default' => null,
                    'rules' => ['nullable', 'integer', 'exists:media,id'],
                ],
            ],
        ],

        'contact' => [
            'label' => 'Informasi Kontak',
            'fields' => [
                'whatsapp' => [
                    'label' => 'Nomor WhatsApp',
                    'type' => 'phone',
                    'default' => '0851-1377-6262',
                    'rules' => ['nullable', 'string', 'max:30'],
                ],
                'email' => [
                    'label' => 'Email',
                    'type' => 'email',
                    'default' => 'infomitra@antaraya.com',
                    'rules' => ['nullable', 'email', 'max:255'],
                ],
                'address' => [
                    'label' => 'Alamat',
                    'type' => 'textarea',
                    'default' => 'Gajah Mada Tower Lt. 19-03, Jl. Gajah Mada No. 19, Jakarta Pusat',
                    'rules' => ['nullable', 'string', 'max:1000'],
                ],
                'pool_address' => [
                    'label' => 'Alamat Pool / Hub Baterai',
                    'type' => 'textarea',
                    'default' => null,
                    'helper' => 'Tampil di footer setelah diisi.',
                    'rules' => ['nullable', 'string', 'max:1000'],
                ],
                'website' => [
                    'label' => 'Website',
                    'type' => 'url',
                    'default' => 'https://antaraya.com',
                    'rules' => ['nullable', 'url:http,https', 'max:255'],
                ],
                'business_hours' => [
                    'label' => 'Jam Layanan',
                    'type' => 'text',
                    'default' => null,
                    'rules' => ['nullable', 'string', 'max:255'],
                ],
            ],
        ],

        // Pesan otomatis per audiens (CLAUDE.md 5A "CTA WhatsApp"). Boleh
        // memakai placeholder variabel kemitraan. Kosong = pakai default ini.
        'whatsapp' => [
            'label' => 'Pesan WhatsApp',
            'fields' => [
                'message_mitra' => [
                    'label' => 'Pesan untuk calon Mitra',
                    'type' => 'textarea',
                    'default' => 'Halo ANTARAYA, saya tertarik menjadi Mitra armada motor listrik. Mohon informasi lebih lanjut.',
                    'maxlength' => 500,
                    'helper' => 'Boleh memakai angka kemitraan, mis. {biaya_kemitraan} atau {kuota_unit}. Kosongkan untuk memakai pesan bawaan.',
                    'rules' => ['nullable', 'string', 'max:500'],
                ],
                'message_driver' => [
                    'label' => 'Pesan untuk calon Driver',
                    'type' => 'textarea',
                    'default' => 'Halo ANTARAYA, saya tertarik menjadi Driver motor listrik tanpa DP. Mohon informasi lebih lanjut.',
                    'maxlength' => 500,
                    'rules' => ['nullable', 'string', 'max:500'],
                ],
                'message_umum' => [
                    'label' => 'Pesan umum',
                    'type' => 'textarea',
                    'default' => 'Halo ANTARAYA, saya ingin konsultasi mengenai kemitraan motor listrik.',
                    'maxlength' => 500,
                    'rules' => ['nullable', 'string', 'max:500'],
                ],
            ],
        ],

        'footer' => [
            'label' => 'Footer',
            'fields' => [
                // Header memakai brand.tagline (sesuai logo); footer memakai yang panjang.
                'tagline' => [
                    'label' => 'Tagline Footer',
                    'type' => 'text',
                    'default' => 'Solusi Mitra Punya Bisnis Armada & Driver Punya Motor Usaha Tanpa DP',
                    'rules' => ['nullable', 'string', 'max:180'],
                ],
                'description' => [
                    'label' => 'Deskripsi Footer',
                    'type' => 'textarea',
                    'default' => null,
                    'rules' => ['nullable', 'string', 'max:1000'],
                ],
                'company' => [
                    'label' => 'Nama Perusahaan',
                    'type' => 'text',
                    'default' => 'PT Jalur Arah Nusantara',
                    'rules' => ['nullable', 'string', 'max:120'],
                ],
                'disclaimer' => [
                    'label' => 'Disclaimer Footer',
                    'type' => 'textarea',
                    'default' => null,
                    'maxlength' => 600,
                    'rules' => ['nullable', 'string', 'max:600'],
                ],
                'copyright' => [
                    'label' => 'Teks Copyright',
                    'type' => 'text',
                    'default' => null,
                    'rules' => ['nullable', 'string', 'max:255'],
                ],
            ],
        ],

        'social' => [
            'label' => 'Media Sosial',
            'fields' => [
                'instagram' => [
                    'label' => 'Instagram',
                    'type' => 'url',
                    'default' => null,
                    'rules' => ['nullable', 'url', 'max:500'],
                ],
                'facebook' => [
                    'label' => 'Facebook',
                    'type' => 'url',
                    'default' => null,
                    'rules' => ['nullable', 'url', 'max:500'],
                ],
                'linkedin' => [
                    'label' => 'LinkedIn',
                    'type' => 'url',
                    'default' => null,
                    'rules' => ['nullable', 'url', 'max:500'],
                ],
                'youtube' => [
                    'label' => 'YouTube',
                    'type' => 'url',
                    'default' => null,
                    'rules' => ['nullable', 'url', 'max:500'],
                ],
                'tiktok' => [
                    'label' => 'TikTok',
                    'type' => 'url',
                    'default' => null,
                    'rules' => ['nullable', 'url', 'max:500'],
                ],
            ],
        ],

        // Tahap 5: tracking klik WhatsApp. Script hanya dimuat di production
        // bila ID diisi (partials/analytics). Kosong = tidak ada tracking.
        'analytics' => [
            'label' => 'Analytics & Tracking',
            'fields' => [
                'ga4_measurement_id' => [
                    'label' => 'Google Analytics 4 — Measurement ID',
                    'type' => 'text',
                    'default' => null,
                    'helper' => 'Format G-XXXXXXXXXX. Kosongkan bila tidak memakai Google Analytics.',
                    'rules' => ['nullable', 'string', 'regex:/^G-[A-Z0-9]{4,15}$/'],
                ],
                'meta_pixel_id' => [
                    'label' => 'Meta Pixel ID',
                    'type' => 'text',
                    'default' => null,
                    'helper' => 'Hanya angka, mis. 123456789012345. Kosongkan bila tidak memakai Meta Pixel.',
                    'rules' => ['nullable', 'string', 'regex:/^\d{5,20}$/'],
                ],
            ],
        ],

        'seo' => [
            'label' => 'SEO Default',
            'fields' => [
                'default_title' => [
                    'label' => 'Meta Title Default',
                    'type' => 'text',
                    'default' => 'ANTARAYA — Kemitraan Armada Motor Listrik',
                    'rules' => ['nullable', 'string', 'max:70'],
                ],
                'default_description' => [
                    'label' => 'Meta Description Default',
                    'type' => 'textarea',
                    'default' => null,
                    'rules' => ['nullable', 'string', 'max:180'],
                ],
                'default_robots' => [
                    'label' => 'Robots Default',
                    'type' => 'select',
                    'options' => [
                        'index,follow' => 'index, follow',
                        'noindex,nofollow' => 'noindex, nofollow',
                    ],
                    'default' => 'index,follow',
                    // Nilai yang sah sendiri mengandung koma, jadi tiap nilai
                    // dikutip (format yang sama dengan hasil Rule::in()).
                    // Sengaja string, bukan objek Rule::in(): objek di file
                    // config membuat `php artisan config:cache` gagal.
                    'rules' => ['nullable', 'in:"index,follow","noindex,nofollow"'],
                ],
                'og_image' => [
                    'label' => 'Gambar saat link dibagikan (Open Graph)',
                    'type' => 'media',
                    'default' => null,
                    'helper' => 'Tampil saat link website dibagikan di WhatsApp atau media sosial. Ukuran ideal 1200 × 630. Kosongkan untuk memakai gambar bawaan ANTARAYA.',
                    'rules' => ['nullable', 'integer', 'exists:media,id'],
                ],
            ],
        ],
    ],
];
