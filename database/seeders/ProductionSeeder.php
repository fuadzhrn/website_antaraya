<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

/**
 * Seeder untuk server production: `php artisan db:seed --class=ProductionSeeder --force`.
 *
 * Hanya membuat struktur CMS (halaman + section; isi bawaan diambil dari
 * config/content/*.php saat render), settings bawaan (angka kemitraan,
 * pesan WhatsApp, kontak), lalu mengimpor gambar bawaan ke Media Library.
 * TIDAK membuat akun admin maupun data uji: admin pertama dibuat dengan
 * `php artisan antaraya:create-admin`.
 *
 * Aman dijalankan ulang: setiap langkah hanya menambah yang belum ada.
 */
class ProductionSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CmsStructureSeeder::class,
            SiteSettingSeeder::class,
        ]);

        $this->command?->getOutput()->writeln('  <comment>antaraya:import-media</comment>');
        Artisan::call('antaraya:import-media', [], $this->command?->getOutput());
    }
}
