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
