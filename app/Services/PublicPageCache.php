<?php

namespace App\Services;

use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Cache data halaman publik versi published (hasil presenter + SEO + JSON-LD)
 * per halaman (Tahap 6). Preview tidak pernah lewat sini.
 *
 * Dikosongkan otomatis setiap kali Page, PageSection, SiteSetting, atau Media
 * tersimpan/terhapus (publish section/SEO, pulihkan revisi, simpan/publish
 * settings termasuk partnership & analytics) dan saat cache settings
 * dibuang. Lihat AppServiceProvider. Setelah deploy: `php artisan cache:clear`.
 */
class PublicPageCache
{
    public const PREFIX = 'antaraya.page.';

    /**
     * @param Closure(): array<string, mixed> $resolver
     * @return array<string, mixed>
     */
    public function remember(string $slug, Closure $resolver): array
    {
        return Cache::rememberForever(self::PREFIX.$slug, $resolver);
    }

    public function has(string $slug): bool
    {
        return Cache::has(self::PREFIX.$slug);
    }

    /** Buang cache semua halaman; bila di dalam transaksi, setelah commit. */
    public function flush(): void
    {
        DB::afterCommit(function () {
            foreach (array_keys(config('cms.pages', [])) as $slug) {
                Cache::forget(self::PREFIX.$slug);
            }
        });
    }
}
