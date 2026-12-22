<?php

namespace Tests\Feature\Qa;

/** B1–B2: semua route publik hidup, link internal & aset tidak putus. */
class RoutesAndLinksTest extends QaTestCase
{
    public function test_public_routes_return_200_and_unknown_urls_return_404(): void
    {
        foreach ([...self::PAGES, '/sitemap.xml', '/robots.txt'] as $url) {
            $this->get($url)->assertOk();
        }

        foreach (['/halaman-acak-'.bin2hex(random_bytes(4)), '/skema-simulasi/xyz', '/daftar-mitra'] as $url) {
            $this->get($url)->assertNotFound()->assertSee('Error 404');
        }
    }

    public function test_every_internal_href_returns_200_and_every_asset_exists(): void
    {
        $checked = [];

        foreach (self::PAGES as $page) {
            $xpath = $this->xpath($this->html($page));

            foreach ($xpath->query('//a[@href]') as $link) {
                $path = $this->internalPath($link->getAttribute('href'));

                if ($path === null || isset($checked[$path]) || str_starts_with($path, '/assets/')) {
                    continue;
                }

                $checked[$path] = true;
                $this->get($path)->assertOk();
            }

            $assets = [];
            foreach ($xpath->query('//img[@src] | //script[@src] | //link[@href][@rel="stylesheet" or @rel="preload" or @rel="icon" or @rel="apple-touch-icon"] | //source[@srcset] | //img[@srcset]') as $element) {
                foreach (['src', 'href'] as $attribute) {
                    if ($element->hasAttribute($attribute)) {
                        $assets[] = $element->getAttribute($attribute);
                    }
                }
                if ($element->hasAttribute('srcset')) {
                    foreach (explode(',', $element->getAttribute('srcset')) as $candidate) {
                        $assets[] = strtok(trim($candidate), ' ');
                    }
                }
            }

            foreach ($assets as $asset) {
                $path = $this->internalPath($asset);

                if ($path === null) {
                    continue;
                }

                $this->assertFileExists(public_path(ltrim($path, '/')), "{$page}: {$asset}");
            }
        }

        $this->assertGreaterThanOrEqual(count(self::PAGES), count($checked));
    }

    /** Path internal tanpa query/fragmen, atau null untuk link luar/anchor/mailto/tel. */
    private function internalPath(string $url): ?string
    {
        if ($url === '' || str_starts_with($url, '#') || preg_match('#^(mailto|tel|data):#i', $url)) {
            return null;
        }

        $parts = parse_url($url);
        $host = $parts['host'] ?? null;

        if ($host !== null && $host !== parse_url(url('/'), PHP_URL_HOST)) {
            return null;
        }

        return $parts['path'] ?? '/';
    }
}
