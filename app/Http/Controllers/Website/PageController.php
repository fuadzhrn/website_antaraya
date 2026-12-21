<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\PageSeoService;
use App\Support\CmsPages;
use Illuminate\View\View;

/**
 * Satu controller untuk semua halaman publik. Slug ditetapkan di
 * routes/web.php lewat ->defaults('slug', …), tidak pernah dari URL.
 */
class PageController extends Controller
{
    public function show(string $slug): View
    {
        return view("pages.{$slug}.index", $this->viewData($slug, 'published'));
    }

    /**
     * Dipakai bersama oleh halaman publik ('published') dan
     * ContentPreviewController ('preview').
     *
     * @param 'published'|'preview' $version
     * @return array{sections: array<string, array<string, mixed>>, seo: array<string, mixed>}
     */
    public function viewData(string $slug, string $version): array
    {
        return [
            'sections' => CmsPages::presenter($slug)->sections($version),
            'seo' => $this->seo($slug, $version),
        ];
    }

    /** @return array{title: string, description: ?string, robots: string, canonical: string, source: array<string, string>} */
    private function seo(string $slug, string $version): array
    {
        $seoService = app(PageSeoService::class);
        $page = Page::where('slug', $slug)->first();

        if (! $page) {
            return [
                'title' => $seoService->staticFallback($slug)['title'] ?? '',
                'description' => null,
                'robots' => 'index,follow',
                'canonical' => url()->current(),
                'source' => ['title' => 'static', 'description' => 'static', 'robots' => 'default', 'canonical' => 'route'],
            ];
        }

        return $seoService->getForPage($page, $seoService->staticFallback($slug), $version);
    }
}
