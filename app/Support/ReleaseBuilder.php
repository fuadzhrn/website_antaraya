<?php

namespace App\Support;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;
use ZipArchive;

/**
 * Menyusun zip rilis untuk hosting tanpa SSH (Hostinger Single):
 *
 *   antaraya-app/  seluruh aplikasi kecuali public/ (berisi vendor, tanpa .env)
 *   public_html/   isi public/, index.php diarahkan ke ../antaraya-app
 *
 * Yang sengaja TIDAK ikut: .env*, .git, node_modules, tests, dist, docs/ai-images/raw,
 * database/*.sqlite, isi storage (hanya kerangka folder), bootstrap/cache/*.php, dan
 * public/storage (upload di server tidak boleh tertimpa saat update).
 */
final class ReleaseBuilder
{
    public const APP_DIR = 'antaraya-app';

    public const PUBLIC_DIR = 'public_html';

    private const EXCLUDED_TOP = ['.git', 'node_modules', 'tests', 'dist'];

    /** @return array{app: int, public: int} jumlah file per folder */
    public function build(string $sourceDir, string $zipPath): array
    {
        $sourceDir = rtrim(str_replace('\\', '/', $sourceDir), '/');
        if (! is_file("{$sourceDir}/public/index.php")) {
            throw new RuntimeException("{$sourceDir}/public/index.php tidak ditemukan.");
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException("Tidak bisa membuat {$zipPath}.");
        }

        $counts = ['app' => 0, 'public' => 0];
        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($sourceDir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST,
        );

        /** @var SplFileInfo $item */
        foreach ($items as $item) {
            $relative = substr(str_replace('\\', '/', $item->getPathname()), strlen($sourceDir) + 1);

            if ($item->isDir()) {
                // Kerangka folder storage & bootstrap/cache tetap ada walau isinya tidak ikut.
                if ($this->isSkeletonDir($relative)) {
                    $zip->addEmptyDir(self::APP_DIR.'/'.$relative);
                }

                continue;
            }

            if ($item->isLink() || ($target = $this->target($relative)) === null) {
                continue;
            }

            if ($relative === 'public/index.php') {
                $zip->addFromString($target, $this->publicIndex((string) file_get_contents($item->getPathname())));
            } else {
                $zip->addFile($item->getPathname(), $target);
            }

            $counts[str_starts_with($target, self::PUBLIC_DIR.'/') ? 'public' : 'app']++;
        }

        // Pengaman tambahan bila antaraya-app suatu saat berada di bawah web root.
        $zip->addFromString(self::APP_DIR.'/.htaccess', "Require all denied\n");
        $counts['app']++;

        if (! $zip->close()) {
            throw new RuntimeException('Gagal menulis zip rilis.');
        }

        return $counts;
    }

    /** Nama entri di zip untuk file sumber, atau null bila tidak ikut. */
    public function target(string $relative): ?string
    {
        $segments = explode('/', $relative);
        $basename = end($segments);

        if (in_array($segments[0], self::EXCLUDED_TOP, true) || str_starts_with($basename, '.env')) {
            return null;
        }

        if ($segments[0] === 'public') {
            $rest = substr($relative, strlen('public/'));
            if ($rest === 'hot' || $rest === 'storage' || str_starts_with($rest, 'storage/')) {
                return null;
            }

            return self::PUBLIC_DIR.'/'.$rest;
        }

        $excluded = str_starts_with($relative, 'docs/ai-images/raw/')
            || preg_match('#^database/.*\.sqlite[^/]*$#', $relative)
            || ($segments[0] === 'storage' && $basename !== '.gitignore')
            || preg_match('#^bootstrap/cache/[^/]+\.php$#', $relative);

        return $excluded ? null : self::APP_DIR.'/'.$relative;
    }

    /** index.php di public_html memuat aplikasi dari ../antaraya-app. */
    public function publicIndex(string $contents): string
    {
        $updated = str_replace("__DIR__.'/../", "__DIR__.'/../".self::APP_DIR.'/', $contents, $count);

        if ($count !== 3) {
            throw new RuntimeException("public/index.php tidak sesuai format bawaan Laravel ({$count} path diganti, seharusnya 3).");
        }

        return $updated;
    }

    private function isSkeletonDir(string $relative): bool
    {
        return $relative === 'storage' || str_starts_with($relative, 'storage/') || $relative === 'bootstrap/cache';
    }
}
