<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA — Konten bawaan Kebijakan Privasi
|--------------------------------------------------------------------------
|
| DRAF, perlu ditinjau klien atau ahli hukum. Hanya memuat hal yang memang
| dilakukan website ini; bagian [ISI OLEH KLIEN] wajib dilengkapi sebelum
| website online.
|
| - body            : Markdown (App\Support\LongText)
| - analytics_body  : hanya tampil bila ID analytics di settings terisi
| - contact_body    : diikuti data perusahaan dari Pengaturan Website
| - draft_note      : hanya tampil di preview admin
|
*/

return [
    'sections' => [
        'content' => [
            'title' => 'Kebijakan Privasi',
            'subtitle' => 'Penjelasan mengenai data yang diproses saat Anda mengunjungi website ANTARAYA.',
            'draft_note' => 'Draf, perlu ditinjau klien atau ahli hukum. Lengkapi bagian [ISI OLEH KLIEN] sebelum website online.',
            'body' => <<<'MARKDOWN'
Berlaku sejak: [ISI OLEH KLIEN]

## Data yang kami kumpulkan

Website ini tidak menyediakan formulir, pendaftaran, atau akun pengunjung. Kami tidak meminta Anda mengisi data pribadi di website ini.

## Percakapan WhatsApp

Tombol konsultasi di website ini membuka aplikasi WhatsApp dengan pesan awal yang dapat Anda ubah sebelum dikirim. Pengiriman pesan diproses oleh WhatsApp sesuai kebijakan privasi WhatsApp.

Nomor telepon, nama profil, dan isi pesan yang Anda kirim kami terima untuk menanggapi pertanyaan Anda.

Lama penyimpanan percakapan dan pihak yang dapat mengaksesnya: [ISI OLEH KLIEN]

## Catatan teknis dan log server

Saat halaman dibuka, server memproses data teknis seperti alamat IP, jenis browser, waktu akses, dan halaman yang dibuka. Data ini dipakai untuk menjalankan dan mengamankan website.

Website memakai cookie teknis untuk sesi dan keamanan.

Lama penyimpanan log server: [ISI OLEH KLIEN]

## Hak Anda

Anda dapat menghubungi kami untuk menanyakan, memperbaiki, atau meminta penghapusan data percakapan Anda.

Prosedur dan waktu penanganan permintaan: [ISI OLEH KLIEN]
MARKDOWN,
            'analytics_body' => <<<'MARKDOWN'
## Cookie dan analytics

Website ini memakai layanan analytics untuk memahami jumlah kunjungan dan penggunaan tombol WhatsApp. Layanan tersebut dapat menyimpan cookie di perangkat Anda. Anda dapat menghapus atau memblokir cookie melalui pengaturan browser.

Layanan analytics yang dipakai: [ISI OLEH KLIEN]
MARKDOWN,
            'contact_body' => "## Kontak perusahaan\n\nUntuk pertanyaan mengenai kebijakan ini, hubungi:",
        ],
    ],
];
