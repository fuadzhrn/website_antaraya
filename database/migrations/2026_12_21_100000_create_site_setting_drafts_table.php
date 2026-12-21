<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Draft untuk grup settings ber-workflow 'draft' (saat ini hanya
     * `partnership`): satu baris per grup, seluruh nilai dalam satu JSON.
     * Sengaja terpisah dari `site_settings`, yang selalu berarti "nilai
     * yang sudah tayang" — draft tidak mungkin terbaca situs publik.
     */
    public function up(): void
    {
        Schema::create('site_setting_drafts', function (Blueprint $table) {
            $table->id();
            $table->string('group')->unique();
            $table->json('values');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_setting_drafts');
    }
};
