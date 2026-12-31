<?php

namespace App\Support;

/**
 * Hosting tanpa SSH (Hostinger Single): aplikasi di `antaraya-app/`, web root
 * di `public_html/` yang sejajar, dan tidak ada folder `public/` di dalam aplikasi.
 * Lokal & staging tetap memakai `{base}/public` seperti biasa.
 */
final class PublicPath
{
    /** Folder public pengganti, atau null bila `{base}/public` ada / tidak ada pengganti. */
    public static function detect(string $basePath): ?string
    {
        if (is_dir($basePath.DIRECTORY_SEPARATOR.'public')) {
            return null;
        }

        $sibling = dirname($basePath).DIRECTORY_SEPARATOR.'public_html';

        return is_dir($sibling) ? $sibling : null;
    }
}
