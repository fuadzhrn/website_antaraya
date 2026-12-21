<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA — Konten bawaan Beranda
|--------------------------------------------------------------------------
|
| Dipakai selama admin belum mengubah section. Sumber: dokumen struktur
| website v2 dari klien, halaman "Beranda". Angka kemitraan selalu berupa
| placeholder (CLAUDE.md 5A "Teks dengan variabel"), bukan angka mati.
| Bentuk CTA & gambar: lihat CmsLinkService dan PagePresenter.
|
*/

$image = fn (string $file, string $alt, string $folder = 'fleet') => ['media_id' => null, 'alt' => $alt, 'path' => "assets/images/{$folder}/{$file}.webp"];
$cta = fn (string $label, string $type, ?string $target = null, ?string $audience = null) => [
    'label' => $label, 'type' => $type, 'target' => $target, 'audience' => $audience, 'message' => null,
];

return [
    'sections' => [
        'hero' => [
            'eyebrow' => 'ANTARAYA — Kemitraan Armada Motor Listrik',
            'eyebrow_mobile' => 'Kemitraan Armada Motor Listrik',
            'title' => 'Jalur Mitra Dapat Armada',
            'title_highlight' => 'Motor Listrik',
            'subtitle' => 'Solusi Mitra punya bisnis armada hingga {kuota_unit} & Driver punya motor usaha baru tanpa DP dengan bagi hasil {persen_mitra} : {persen_antaraya}.',
            'subtitle_mobile' => 'Mitra punya bisnis armada hingga {kuota_unit}, Driver punya motor usaha baru tanpa DP.',
            'primary_cta' => $cta('Hitung Simulasi Bagi Hasil', 'anchor', 'schemes#calculator'),
            'secondary_cta' => $cta('Konsultasi via WhatsApp', 'whatsapp', null, 'umum'),
            'image_left' => $image('driver-penumpang', 'Driver motor listrik mengantar penumpang'),
            'image_center' => $image('motor-maxi-polytron', 'Motor listrik kelas MAXI'),
            'image_right' => $image('driver-pesan-antar-makanan', 'Driver motor listrik mengantar pesanan makanan'),
            'note' => 'Visual merupakan ilustrasi; tipe & merek motor menyesuaikan ketersediaan',
        ],

        // Nilainya dari settings; di sini hanya label (HomePresenter::figures()).
        'key-figures' => [
            'title' => 'Angka penting kemitraan ANTARAYA',
            'quota_label' => 'Kuota per kemitraan',
            'down_payment_label' => 'DP biaya kemitraan',
            'share_label' => 'Bagi hasil laba bersih',
            'driver_value' => 'Tanpa DP',
            'driver_label' => 'Motor baru untuk driver',
        ],

        'advantages' => [
            'eyebrow' => 'Keunggulan utama',
            'title' => 'Satu kemitraan, solusi untuk Mitra dan Driver',
            'subtitle' => null,
            'items' => [
                [
                    'icon' => 'handshake',
                    'title' => 'Solusi bagi Mitra',
                    'text' => 'Memiliki bisnis armada hingga {kuota_unit} motor listrik dengan biaya kemitraan {biaya_kemitraan} dan DP {dp_kemitraan} untuk masa kemitraan {masa_kemitraan}.',
                ],
                [
                    'icon' => 'bike',
                    'title' => 'Solusi bagi Driver',
                    'text' => 'Miliki motor listrik baru tanpa DP dengan setoran harian ringan ({setoran_swap_min} - {setoran_maxi_max}/hari) hingga lunas dan menjadi milik driver sepenuhnya.',
                ],
                [
                    'icon' => 'hand-coins',
                    'title' => 'Pembagian laba bersih yang adil',
                    'text' => 'Laba bersih dibagi {persen_mitra} untuk Mitra dan {persen_antaraya} untuk ANTARAYA.',
                ],
                [
                    'icon' => 'smartphone',
                    'title' => 'Terhubung ekosistem multi-aplikasi',
                    'text' => 'Grab, Gojek, Maxim & Lalamove pada 3 layanan: antar penumpang, pesan-antar makanan, dan pengiriman paket instan.',
                ],
            ],
        ],

        'why-electric' => [
            'eyebrow' => 'Mengapa motor listrik?',
            'title' => 'Motor bensin dan motor listrik, dibandingkan',
            'subtitle' => null,
            'image' => $image('tukar-baterai', 'Ilustrasi driver menukar baterai motor listrik di stasiun penukaran', 'home'),
            'petrol_label' => 'Motor Bensin',
            'electric_label' => 'Motor Listrik',
            'rows' => [
                ['aspect' => 'Biaya energi harian', 'petrol' => 'BBM Rp50.000 - Rp70.000 per hari.', 'electric' => 'Listrik Rp10.000 - Rp35.000 per hari.'],
                ['aspect' => 'Perawatan rutin', 'petrol' => 'Ganti oli berkala, busi, rantai/CVT, dan servis rutin.', 'electric' => 'Tanpa oli mesin, komponen bergerak minimal.'],
                ['aspect' => 'Prioritas order', 'petrol' => 'Standar di aplikasi.', 'electric' => 'Prioritas order & program EV Grab / Gojek.'],
                ['aspect' => 'Pendapatan driver', 'petrol' => 'Penghasilan bersih driver tergerus biaya BBM & servis.', 'electric' => 'Margin bersih driver lebih tinggi & retensi kuat.'],
            ],
            'note' => 'Angka biaya merupakan estimasi dan dapat berbeda sesuai jarak tempuh, tipe motor, dan tarif yang berlaku.',
        ],

        // Nilainya dari settings; di sini hanya label.
        'partnership-summary' => [
            'eyebrow' => 'Struktur kemitraan',
            'title' => 'Struktur Kemitraan & Kuota',
            'subtitle' => 'Kemitraan 1 pintu untuk armada motor listrik baru.',
            'image' => $image('hub-armada', 'Ilustrasi hub armada dengan deretan motor listrik', 'home'),
            'fee_label' => 'Biaya kemitraan',
            'down_payment_label' => 'DP biaya kemitraan',
            'term_label' => 'Masa kemitraan',
            'quota_label' => 'Kuota motor listrik baru',
            'cta' => $cta('Lihat simulasi lengkap', 'anchor', 'schemes#calculator'),
        ],

        'ecosystem' => [
            'eyebrow' => 'Ekosistem',
            'title' => 'Mitra aplikator & merek motor listrik',
            'subtitle' => null,
            'apps_label' => 'Aplikator',
            'apps' => array_map(fn (string $name) => ['name' => $name, 'logo' => ['media_id' => null, 'alt' => "Logo {$name}", 'path' => null]], ['Grab', 'Gojek', 'Maxim', 'Lalamove']),
            'brands_label' => 'Merek motor listrik',
            'brands' => array_map(fn (string $name) => ['name' => $name, 'logo' => ['media_id' => null, 'alt' => "Logo {$name}", 'path' => null]], ['Polytron', 'VinFast', 'Smoot']),
        ],

        'closing-cta' => [
            'eyebrow' => 'SIAP MEMULAI?',
            'title' => 'Mulai bisnis armada motor listrik bersama ANTARAYA',
            'subtitle' => 'Kuota {kuota_unit} per kemitraan dengan DP awal {dp_kemitraan}.',
            'cta' => $cta('Konsultasi Gratis', 'whatsapp', null, 'mitra'),
        ],
    ],
];
