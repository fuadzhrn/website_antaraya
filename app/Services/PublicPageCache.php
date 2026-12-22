<?php

namespace App\Services;

use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;
use LogicException;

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

    private const HTML_MARKER = '__html';

    /**
     * @param Closure(): array<string, mixed> $resolver
     * @return array<string, mixed>
     */
    public function remember(string $slug, Closure $resolver): array
    {
        $cached = Cache::get(self::PREFIX.$slug);

        if (is_array($cached) && ($decoded = $this->decode($cached)) !== null) {
            return $decoded;
        }

        $data = $resolver();
        Cache::forever(self::PREFIX.$slug, $this->encode($data));

        return $data;
    }

    /**
     * Cache Laravel 13 menolak membuka objek PHP (config cache.serializable_classes
     * = false), jadi hanya data polos yang disimpan: HtmlString menjadi
     * ['__html' => string]. Objek lain tidak boleh masuk cache.
     *
     * @param array<array-key, mixed> $data
     * @return array<array-key, mixed>
     */
    private function encode(array $data): array
    {
        return array_map(function (mixed $value) {
            return match (true) {
                $value instanceof HtmlString => [self::HTML_MARKER => $value->toHtml()],
                is_array($value) => $this->encode($value),
                is_object($value) => throw new LogicException('PublicPageCache hanya menerima data polos, bukan '.get_class($value).'.'),
                default => $value,
            };
        }, $data);
    }

    /**
     * Kebalikan encode(). Null bila data cache rusak (mis. objek dari versi
     * lama yang tidak bisa dibuka), agar dihitung ulang.
     *
     * @param array<array-key, mixed> $data
     * @return array<array-key, mixed>|null
     */
    private function decode(array $data): ?array
    {
        $result = [];

        foreach ($data as $key => $value) {
            if (is_object($value)) {
                return null;
            }

            if (is_array($value) && array_keys($value) === [self::HTML_MARKER] && is_string($value[self::HTML_MARKER])) {
                $result[$key] = new HtmlString($value[self::HTML_MARKER]);
            } elseif (is_array($value)) {
                $decoded = $this->decode($value);
                if ($decoded === null) {
                    return null;
                }
                $result[$key] = $decoded;
            } else {
                $result[$key] = $value;
            }
        }

        return $result;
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
