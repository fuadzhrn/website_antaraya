<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\PageSeoService;
use App\Support\CmsPages;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

/**
 * Generates sitemap.xml from the public pages in config('cms.pages') —
 * never from an open-ended database query, never a per-admin-editable
 * list. A page is only left out when its Published robots setting is
 * explicitly "noindex,nofollow" (see PageSeoService); nothing else about
 * a page (draft content, section visibility) changes what appears here.
 *
 * URL memakai APP_URL; lastmod = waktu publish terakhir halaman (section
 * atau SEO), dengan updated_at halaman sebagai cadangan.
 */
class SitemapController extends Controller
{
    public function index(PageSeoService $seoService): Response
    {
        $pages = Page::whereIn('slug', array_keys(config('cms.pages')))
            ->withMax('sections', 'published_at')
            ->get()
            ->keyBy('slug');

        $urls = [];

        foreach (array_keys(config('cms.pages')) as $slug) {
            $url = CmsPages::publicUrl($slug);

            if ($url === null) {
                continue; // Halaman belum dibangun.
            }

            $page = $pages->get($slug);
            $robots = $page ? $seoService->resolveRobots($page->meta_robots) : 'index,follow';

            if ($robots === 'noindex,nofollow') {
                continue;
            }

            $urls[] = [
                'loc' => PageSeoService::absoluteUrl(parse_url($url, PHP_URL_PATH) ?? '/'),
                'lastmod' => $this->lastPublished($page)->toAtomString(),
                'changefreq' => $slug === 'home' ? 'daily' : 'weekly',
                'priority' => $slug === 'home' ? '1.0' : '0.8',
            ];
        }

        $xml = view('sitemap.index', ['urls' => $urls])->render();

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /** robots.txt dinamis agar baris Sitemap selalu memakai APP_URL. */
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /_styleguide',
            '',
            'Sitemap: '.PageSeoService::absoluteUrl('sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    private function lastPublished(?Page $page): Carbon
    {
        $dates = array_filter([
            $page?->sections_max_published_at ? Carbon::parse($page->sections_max_published_at) : null,
            $page?->seo_published_at,
        ]);

        return $dates !== [] ? max($dates) : ($page?->updated_at ?? now());
    }
}
