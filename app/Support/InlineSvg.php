<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * Membaca file SVG ikon dari public/assets/icons/{set}/{nama}.svg (disalin
 * oleh `npm run assets:copy`) untuk disisipkan inline oleh <x-icon> dan
 * <x-brand-icon>. Hasil baca di-cache per request (static array), jadi satu
 * ikon yang muncul berkali-kali di satu halaman hanya dibaca sekali.
 *
 * Yang disimpan hanya viewBox dan isi di dalam <svg> (tanpa komentar
 * lisensi dan tanpa <title>) — atribut root (ukuran, stroke, aria)
 * ditentukan oleh komponen Blade, bukan oleh file sumber.
 */
class InlineSvg
{
    public const SET_LUCIDE = 'lucide';

    public const SET_BRANDS = 'brands';

    /** @var array<string, array{viewBox: string, inner: string}|null> */
    private static array $cache = [];

    /**
     * @return array{viewBox: string, inner: string}|null null bila ikon tidak ada
     *                                                     (hanya saat APP_DEBUG=false)
     *
     * @throws InvalidArgumentException bila ikon tidak ada dan APP_DEBUG=true
     */
    public static function get(string $set, string $name): ?array
    {
        $cacheKey = $set.'/'.$name;

        if (array_key_exists($cacheKey, self::$cache)) {
            return self::$cache[$cacheKey];
        }

        $svg = self::read($set, $name);

        if ($svg === null && config('app.debug')) {
            throw new InvalidArgumentException(sprintf(
                'Ikon "%s" tidak ditemukan di public/assets/icons/%s/. Tambahkan namanya ke %s di scripts/copy-assets.mjs, lalu jalankan "npm run assets:copy".',
                $name,
                $set,
                $set === self::SET_BRANDS ? 'BRAND_ICONS' : 'ICONS',
            ));
        }

        return self::$cache[$cacheKey] = $svg;
    }

    /**
     * @return array{viewBox: string, inner: string}|null
     */
    private static function read(string $set, string $name): ?array
    {
        // Nama ikon hanya huruf kecil, angka, dan tanda hubung — tidak
        // pernah dipakai mentah untuk membentuk path (anti path traversal).
        if (! in_array($set, [self::SET_LUCIDE, self::SET_BRANDS], true)
            || preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $name) !== 1) {
            return null;
        }

        $path = public_path("assets/icons/{$set}/{$name}.svg");

        if (! is_file($path)) {
            return null;
        }

        $source = (string) file_get_contents($path);

        if (preg_match('/<svg\b([^>]*)>(.*)<\/svg>/is', $source, $matches) !== 1) {
            return null;
        }

        $viewBox = preg_match('/viewBox="([^"]+)"/i', $matches[1], $viewBoxMatch) === 1
            ? $viewBoxMatch[1]
            : '0 0 24 24';

        $inner = preg_replace(['/<!--.*?-->/s', '/<title>.*?<\/title>/is'], '', $matches[2]) ?? '';
        $inner = trim((string) preg_replace('/>\s+</', '><', $inner));

        return ['viewBox' => $viewBox, 'inner' => $inner];
    }
}
