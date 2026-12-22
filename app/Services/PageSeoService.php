<?php

namespace App\Services;

use App\Models\Page;

/**
 * Assembles the final title/description/robots/canonical for one page by
 * layering: page SEO fields -> global seo.* site setting -> static
 * fallback supplied by the caller -> brand name (title only). Read-only —
 * never writes to the database, never makes an HTTP request, never
 * invents content beyond these four documented layers.
 *
 * $version controls ONLY which page-level fields are read (Published vs
 * Draft-or-Published) — it is always decided server-side by the caller,
 * exactly like ContentService::getPageSectionsContent()'s $version.
 */
class PageSeoService
{
    public const DESCRIPTION_MAX = 155;

    public function __construct(private readonly SettingsService $settingsService)
    {
    }

    /**
     * @param array{title?: ?string, description?: ?string} $fallback
     * @return array{title: string, description: ?string, robots: string, canonical: string, source: array<string, string>}
     */
    public function getForPage(Page $page, array $fallback = [], string $version = 'published'): array
    {
        return $version === 'preview'
            ? $this->getPreview($page, $fallback)
            : $this->getPublished($page, $fallback);
    }

    /**
     * @param array{title?: ?string, description?: ?string} $fallback
     * @return array{title: string, description: ?string, robots: string, canonical: string, source: array<string, string>}
     */
    public function getPublished(Page $page, array $fallback = []): array
    {
        return $this->assemble($page, $page->publishedSeoData(), $fallback);
    }

    /**
     * @param array{title?: ?string, description?: ?string} $fallback
     * @return array{title: string, description: ?string, robots: string, canonical: string, source: array<string, string>}
     */
    public function getPreview(Page $page, array $fallback = []): array
    {
        return $this->assemble($page, $page->previewSeoData(), $fallback);
    }

    /**
     * @param array{meta_title: ?string, meta_description: ?string, meta_robots: ?string, canonical_url: ?string} $seoData
     * @param array{title?: ?string, description?: ?string} $fallback
     * @return array{title: string, description: ?string, robots: string, canonical: string, source: array<string, string>}
     */
    private function assemble(Page $page, array $seoData, array $fallback): array
    {
        $brandName = $this->settingsService->get('brand.name', 'ANTARAYA');

        $titleSource = 'page';
        $title = $seoData['meta_title'];

        // Selain Beranda, judul bawaan memuat nama halaman agar tiap halaman
        // punya <title> sendiri sebelum admin mengisinya.
        if ($title === null && isset($fallback['page_title'])) {
            $title = "{$fallback['page_title']} | {$brandName}";
            $titleSource = 'static';
        }

        if ($title === null) {
            $title = $this->settingsService->get('seo.default_title');
            $titleSource = 'global';
        }

        if ($title === null) {
            $title = $fallback['title'] ?? null;
            $titleSource = 'static';
        }

        if ($title === null) {
            $title = $brandName;
            $titleSource = 'static';
        }

        $descriptionSource = 'page';
        $description = $seoData['meta_description'];

        // Deskripsi bawaan per halaman (kalimat pembuka halaman) didahulukan
        // dari deskripsi global, agar tiap halaman punya deskripsi sendiri.
        if ($description === null) {
            $description = $fallback['description'] ?? null;
            $descriptionSource = 'static';
        }

        if ($description === null) {
            $description = $this->settingsService->get('seo.default_description');
            $descriptionSource = 'global';
        }

        [$robots, $robotsSource] = $this->resolveRobotsWithSource($seoData['meta_robots']);
        [$canonical, $canonicalSource] = $this->resolveCanonicalWithSource($page, $seoData['canonical_url']);

        return [
            'title' => $title,
            'description' => $description,
            'robots' => $robots,
            'canonical' => $canonical,
            'source' => [
                'title' => $titleSource,
                'description' => $descriptionSource,
                'robots' => $robotsSource,
                'canonical' => $canonicalSource,
            ],
        ];
    }

    public function resolveRobots(?string $pageRobots): string
    {
        return $this->resolveRobotsWithSource($pageRobots)[0];
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function resolveRobotsWithSource(?string $pageRobots): array
    {
        if ($pageRobots !== null && $pageRobots !== '') {
            return [$pageRobots, 'page'];
        }

        $globalRobots = $this->settingsService->get('seo.default_robots');

        if ($globalRobots !== null && $globalRobots !== '') {
            return [$globalRobots, 'global'];
        }

        return ['index,follow', 'default'];
    }

    public function resolveCanonical(Page $page, ?string $canonical): string
    {
        return $this->resolveCanonicalWithSource($page, $canonical)[0];
    }

    /**
     * Title/description bawaan per halaman, dipakai bila admin belum
     * mengisi SEO halaman. Shared by every public controller and the admin
     * SEO editor so there is exactly one place holding this logic.
     *
     * - Beranda: "{brand} — Kemitraan Armada Motor Listrik"; halaman lain
     *   "{nama halaman} | {brand}" (lihat assemble()).
     * - Deskripsi: kalimat pembuka halaman = sub-judul bawaan hero/page-header
     *   di config/content/{slug}.php (diambil dari struktur website v2),
     *   placeholder angka kemitraan dirender, maksimal 155 karakter.
     *
     * @return array{title: ?string, description: ?string, page_title?: ?string}
     */
    public function staticFallback(string $slug): array
    {
        $sections = config("content.{$slug}.sections", []);
        $opening = $sections['hero']['subtitle'] ?? $sections['page-header']['subtitle'] ?? $sections['content']['subtitle'] ?? null;
        $description = is_string($opening) && $opening !== '' ? $this->metaDescription($opening) : null;

        if ($slug === 'home') {
            return [
                'title' => $this->settingsService->get('brand.name', 'ANTARAYA').' — Kemitraan Armada Motor Listrik',
                'description' => $description,
            ];
        }

        return ['title' => null, 'description' => $description, 'page_title' => config("cms.pages.{$slug}.name")];
    }

    /** Teks polos ≤ 155 karakter, placeholder variabel kemitraan dirender. */
    public function metaDescription(string $text): string
    {
        $plain = app(PartnershipTextService::class)->plain($text);
        $plain = trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($plain), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        if (mb_strlen($plain) <= self::DESCRIPTION_MAX) {
            return $plain;
        }

        $cut = mb_substr($plain, 0, self::DESCRIPTION_MAX - 1);
        $space = mb_strrpos($cut, ' ');

        return rtrim($space !== false ? mb_substr($cut, 0, $space) : $cut, " ,.;:").'…';
    }

    /**
     * Canonical selalu memakai APP_URL (bukan host request), agar tidak
     * pernah menunjuk ke alamat lokal/IP saat diakses lewat domain lain.
     */
    public static function absoluteUrl(string $path): string
    {
        return rtrim((string) config('app.url'), '/').'/'.ltrim($path, '/');
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function resolveCanonicalWithSource(Page $page, ?string $canonical): array
    {
        if ($canonical !== null && $canonical !== '') {
            return [$canonical, 'custom'];
        }

        return [self::absoluteUrl(route($page->route_name, [], false)), 'route'];
    }
}
