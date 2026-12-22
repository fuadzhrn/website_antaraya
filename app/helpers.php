<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA — Helper global
|--------------------------------------------------------------------------
|
| Didaftarkan lewat composer.json -> autoload.files.
|
*/

if (! function_exists('asset_v')) {
    /**
     * URL aset lokal di public/ + penanda versi ?v={filemtime}, agar browser
     * mengambil file baru setiap kali file berubah. Bila file tidak ada,
     * URL dikembalikan tanpa ?v (tidak pernah melempar error).
     *
     * Contoh: asset_v('assets/css/base/variables.css')
     */
    function asset_v(string $path): string
    {
        $path = ltrim($path, '/');
        $fullPath = public_path($path);

        if (! is_file($fullPath)) {
            return asset($path);
        }

        return asset($path).'?v='.filemtime($fullPath);
    }
}

if (! function_exists('partnership_text')) {
    /**
     * Ganti placeholder variabel kemitraan ({biaya_kemitraan}, {kuota_unit}, …)
     * dengan nilai tayang yang sudah diformat. Hasilnya sudah di-escape:
     * tampilkan dengan {!! partnership_text($text) !!}, bukan {{ }}.
     */
    function partnership_text(string $text): string
    {
        return app(\App\Services\PartnershipTextService::class)->html($text);
    }
}

if (! function_exists('whatsapp_url')) {
    /**
     * Link wa.me untuk audiens mitra | driver | umum. Tanpa $message memakai
     * pesan bawaan dari Pengaturan Website. String kosong bila nomor belum
     * diisi — di Blade sebaiknya pakai <x-whatsapp-button>.
     */
    function whatsapp_url(string $audience, ?string $message = null): string
    {
        return app(\App\Services\WhatsAppLinkService::class)->url($audience, $message) ?? '';
    }
}

if (! function_exists('csp_nonce')) {
    /**
     * Nonce Content-Security-Policy request ini, untuk atribut nonce="" pada
     * setiap <script> inline (lihat SetSecurityHeaders).
     */
    function csp_nonce(): string
    {
        return \App\Support\Csp::nonce();
    }
}
