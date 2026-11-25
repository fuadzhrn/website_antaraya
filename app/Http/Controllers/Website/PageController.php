<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\PageSeoService;
use Illuminate\View\View;

/**
 * Public page controller. Tahap 1: only the Beranda placeholder remains —
 * each ANTARAYA page (and its presenter) is added in a later stage.
 */
class PageController extends Controller
{
    public function home(PageSeoService $seoService): View
    {
        return view('pages.home.index', [
            'seo' => $this->seoFor('home', $seoService, 'published'),
        ]);
    }

    /**
     * Shared SEO data builder — used by both the public routes (always
     * $version='published') and ContentPreviewController (always
     * $version='preview'). Never derives $version from a request/query
     * parameter.
     *
     * @return array{title: string, description: ?string, robots: string, canonical: string, source: array<string, string>}
     */
    public function seoFor(string $slug, PageSeoService $seoService, string $version): array
    {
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
