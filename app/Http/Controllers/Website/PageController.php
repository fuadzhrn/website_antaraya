<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\PageSeoService;
use App\Services\PublicPageCache;
use App\Services\StructuredDataService;
use App\Support\CmsPages;
use Illuminate\View\View;

/**
 * Satu controller untuk semua halaman publik. Slug ditetapkan di
 * routes/web.php lewat ->defaults('slug', …), tidak pernah dari URL.
 */
class PageController extends Controller
{
    public function show(string $slug, PublicPageCache $cache): View
    {
        // Versi published di-cache per halaman (konten + settings + SEO).
        // Request ber-query string (mis. ?kelas= di kalkulator) tidak di-cache
        // karena hasil presenter bergantung pada query.
        $data = request()->query() === []
            ? $cache->remember($slug, fn () => $this->viewData($slug, 'published'))
            : $this->viewData($slug, 'published');

        return view("pages.{$slug}.index", $data);
    }

    /**
     * Dipakai bersama oleh halaman publik ('published') dan
     * ContentPreviewController ('preview', tidak pernah di-cache).
     *
     * @param 'published'|'preview' $version
     * @return array{sections: array<string, array<string, mixed>>, seo: array<string, mixed>, structuredData: list<array<string, mixed>>}
     */
    public function viewData(string $slug, string $version): array
    {
        $sections = CmsPages::presenter($slug)->sections($version);
        $seo = $this->seo($slug, $version);

        return [
            'sections' => $sections,
            'seo' => $seo,
            'structuredData' => app(StructuredDataService::class)->forPage($slug, $sections, $seo['canonical']),
        ];
    }

    /** @return array{title: string, description: ?string, robots: string, canonical: string, source: array<string, string>} */
    private function seo(string $slug, string $version): array
    {
        $seoService = app(PageSeoService::class);
        $page = Page::where('slug', $slug)->first();

        if (! $page) {
            $fallback = $seoService->staticFallback($slug);

            return [
                'title' => $fallback['title'] ?? $fallback['page_title'] ?? '',
                'description' => $fallback['description'],
                'robots' => 'index,follow',
                'canonical' => PageSeoService::absoluteUrl(request()->path()),
                'source' => ['title' => 'static', 'description' => 'static', 'robots' => 'default', 'canonical' => 'route'],
            ];
        }

        return $seoService->getForPage($page, $seoService->staticFallback($slug), $version);
    }
}
