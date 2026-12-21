<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA — Konten bawaan Pilihan Armada
|--------------------------------------------------------------------------
|
| Dipakai selama admin belum mengubah section. Sumber: dokumen struktur
| website v2 dari klien, halaman "Pilihan Armada Motor Listrik". Rentang
| setoran tiap kelas diambil dari settings (FleetPresenter), tidak ditulis
| di sini. Biaya energi listrik/bensin adalah teks biasa, bukan settings.
|
| [kelas] di pesan WhatsApp diganti nama kelas pada kartu yang diklik.
|
*/

$image = fn (string $file, string $alt, string $folder = 'fleet') => ['media_id' => null, 'alt' => $alt, 'path' => "assets/images/{$folder}/{$file}.webp"];

return [
    'sections' => [
        'page-header' => [
            'eyebrow' => 'Pilihan Armada',
            'title' => 'Klasifikasi pilihan tipe & merek motor listrik baru',
            'subtitle' => 'Tersedia kategori kelas motor listrik SWAP, BAAS, dan MAXI dengan unit 100% baru yang hemat biaya energi, minim perawatan, dan mendapat prioritas order di aplikasi.',
            'image' => $image('motor-maxi-polytron', 'Ilustrasi motor listrik kelas MAXI di atas jalan'),
        ],

        'classes' => [
            'eyebrow' => 'Tiga kelas motor',
            'title' => 'Kategori kelas motor listrik',
            'subtitle' => null,
            'example_label' => 'Contoh',
            'deposit_label' => 'Setoran driver',
            'items' => [
                [
                    'class' => 'swap',
                    'name' => 'Kelas Komuter / Swap',
                    'example' => 'Smoot Zuzu',
                    'text' => 'Kemudahan tukar baterai di titik swap station untuk mobilitas harian yang cepat.',
                    'image' => $image('motor-swap-zuzu-tukar-baterai', 'Ilustrasi motor listrik kelas SWAP dengan penukaran baterai'),
                ],
                [
                    'class' => 'baas',
                    'name' => 'Kelas BaaS / Menengah',
                    'example' => 'VinFast Feliz II',
                    'text' => 'Sistem sewa baterai terpisah (Battery as a Service) sehingga harga cicilan unit motor lebih terjangkau.',
                    // Sementara: belum ada foto VinFast Feliz II (CLAUDE.md bagian 7 no. 10).
                    'image' => $image('tukar-baterai', 'Ilustrasi driver menukar baterai motor listrik di stasiun penukaran', 'home'),
                ],
                [
                    'class' => 'maxi',
                    'name' => 'Kelas Maxi / Flagship',
                    'example' => 'Polytron Fox-350',
                    'text' => 'Bodi besar, nyaman untuk penumpang, serta kapasitas angkut makanan dan paket yang luas.',
                    'image' => $image('motor-maxi-polytron', 'Ilustrasi motor listrik kelas MAXI berbodi besar'),
                ],
            ],
            'whatsapp_label' => 'Tanya kelas ini',
            'whatsapp_message' => 'Halo ANTARAYA, saya ingin bertanya tentang motor listrik [kelas]. Mohon informasi lebih lanjut.',
        ],

        'visual-disclaimer' => [
            'title' => 'Visual merupakan ilustrasi',
            'text' => 'Spesifikasi tipe dan merek motor listrik dibuat general dan opsional agar fleksibel menyesuaikan ketersediaan pasokan pabrikan, jaringan pengisian atau penukaran baterai di kota operasional, serta pilihan paket mitra.',
        ],

        'why-electric-fleet' => [
            'eyebrow' => 'Keunggulan armada',
            'title' => 'Mengapa armada motor listrik ANTARAYA?',
            'subtitle' => null,
            'items' => [
                [
                    'icon' => 'zap',
                    'title' => 'Biaya energi harian sangat hemat',
                    'text' => 'Pengeluaran listrik hanya Rp10.000 - Rp35.000 per hari dibandingkan BBM motor bensin sebesar Rp50.000 - Rp70.000 per hari.',
                ],
                [
                    'icon' => 'wrench',
                    'title' => 'Perawatan rutin minimal',
                    'text' => 'Tanpa ganti oli mesin, busi, maupun rantai/CVT sehingga menekan biaya operasional dan waktu henti kendaraan.',
                ],
                [
                    // Dasar klaim menunggu konfirmasi klien (CLAUDE.md bagian 7 no. 9).
                    'icon' => 'smartphone',
                    'title' => 'Prioritas order & program EV aplikasi',
                    'text' => 'Mendapatkan prioritas order serta dukungan program khusus kendaraan listrik di Grab dan Gojek.',
                ],
                [
                    'icon' => 'hand-coins',
                    'title' => 'Margin bersih driver lebih tinggi & retensi kuat',
                    'text' => 'Efisiensi biaya harian membuat penghasilan bersih driver lebih besar sehingga kedisiplinan setoran harian terjaga.',
                ],
            ],
            'note' => 'Angka biaya merupakan estimasi dan dapat berbeda sesuai jarak tempuh, tipe motor, dan tarif yang berlaku.',
        ],

        'closing-cta' => [
            'eyebrow' => 'SIAP MEMULAI?',
            'title' => 'Ingin tahu armada yang sesuai untuk bisnis Anda?',
            'subtitle' => 'Diskusikan pilihan kelas motor dan kuota {kuota_unit} bersama tim ANTARAYA.',
            'cta' => ['label' => 'Konsultasi Gratis', 'type' => 'whatsapp', 'target' => null, 'audience' => 'mitra', 'message' => null],
        ],
    ],
];
