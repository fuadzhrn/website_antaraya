<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Migration data: konten & SEO awal (dari seeder) sudah tayang sejak dibuat,
 * tetapi waktu publish-nya kosong sehingga admin melihat "waktu publish
 * belum tercatat". Isi dengan waktu pembuatan baris. Hanya mengisi yang
 * kosong; tidak mengubah apa pun yang sudah tercatat.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('page_sections')
            ->whereNull('published_at')
            ->update(['published_at' => DB::raw('COALESCE(created_at, CURRENT_TIMESTAMP)')]);

        DB::table('pages')
            ->whereNull('seo_published_at')
            ->update(['seo_published_at' => DB::raw('COALESCE(created_at, CURRENT_TIMESTAMP)')]);
    }

    public function down(): void
    {
        // Tidak dikembalikan: nilai kosong sebelumnya tidak membawa informasi.
    }
};
