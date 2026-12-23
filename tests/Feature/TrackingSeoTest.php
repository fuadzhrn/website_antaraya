<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use App\Services\SettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/** Tahap 5+6: tracking WhatsApp, SEO, dan performa. */
class TrackingSeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function setting(string $group, string $key, mixed $value, string $type = 'text'): void
    {
        SiteSetting::query()->updateOrCreate(['group' => $group, 'key' => $key], ['type' => $type, 'value' => $value]);
        app(SettingsService::class)->forgetCache();
    }

    private function actingAsAdmin(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'is_active' => true])->save();
        $this->actingAs($admin);
    }

    private function fillAnalyticsIds(): void
    {
        $this->setting('analytics', 'ga4_measurement_id', 'G-AB12CD34EF');
        $this->setting('analytics', 'meta_pixel_id', '123456789012345');
    }

    public function test_staging_is_noindex_everywhere_and_never_loads_analytics(): void
    {
        $this->fillAnalyticsIds();
        $this->app['env'] = 'staging';

        foreach (['/', '/skema-simulasi', '/kebijakan-privasi'] as $url) {
            $this->get($url)->assertOk()
                ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
                ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
                ->assertDontSee('tracking.js')
                ->assertDontSee('ca-analytics-config');
        }

        $this->get('/sitemap.xml')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get('/halaman-tidak-ada')->assertNotFound()->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->app['env'] = 'production';
        $this->get('/')->assertHeaderMissing('X-Robots-Tag')
            ->assertSee('<meta name="robots" content="index, follow">', false);
    }

    public function test_analytics_is_loaded_only_in_production_with_an_id(): void
    {
        $this->app['env'] = 'production';
        $this->get('/')->assertOk()->assertDontSee('tracking.js')->assertDontSee('ca-analytics-config');

        $this->fillAnalyticsIds();
        $this->app['env'] = 'testing';
        $this->get('/')->assertDontSee('tracking.js');

        $this->app['env'] = 'production';
        $html = $this->get('/skema-simulasi')->assertOk()->getContent();
        $this->assertStringContainsString('assets/js/global/tracking.js', $html);
        $this->assertMatchesRegularExpression('#<script src="[^"]+tracking\.js\?v=\d+" async></script>#', $html);
        preg_match('#<script type="application/json" nonce="[^"]+" id="ca-analytics-config">(.*?)</script>#s', $html, $match);
        $this->assertSame(['ga4' => 'G-AB12CD34EF', 'metaPixel' => '123456789012345'], json_decode($match[1], true));
        // Tidak ada script pihak ketiga inline: tracking.js yang memuatnya.
        $this->assertStringNotContainsString('googletagmanager.com/gtag/js', $html);
        $this->assertStringNotContainsString('fbevents.js', $html);
    }

    public function test_analytics_is_never_loaded_in_admin_or_preview(): void
    {
        $this->fillAnalyticsIds();
        $this->app['env'] = 'production';
        $this->actingAsAdmin();

        $this->get(route('admin.settings.index'))->assertOk()->assertDontSee('tracking.js');
        $this->get(URL::temporarySignedRoute('admin.preview.page', now()->addMinute(), ['page' => 'home']))
            ->assertOk()->assertDontSee('tracking.js')->assertDontSee('ca-analytics-config');
    }

    public function test_invalid_analytics_ids_are_rejected_and_never_rendered(): void
    {
        $this->actingAsAdmin();
        $this->patch(route('admin.settings.update'), ['settings' => ['analytics' => ['ga4_measurement_id' => 'UA-12345-1', 'meta_pixel_id' => '12ab']]])
            ->assertSessionHasErrors(['settings.analytics.ga4_measurement_id', 'settings.analytics.meta_pixel_id']);

        $this->setting('analytics', 'ga4_measurement_id', '"><script>alert(1)</script>');
        $this->app['env'] = 'production';
        $this->get('/')->assertDontSee('tracking.js')->assertDontSee('alert(1)', false);
    }

    /** @return list<array<string, mixed>> */
    private function jsonLd(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json" nonce="[^"]+">(.*?)</script>#s', $html, $matches);

        return array_map(function (string $json) {
            $data = json_decode($json, true);
            $this->assertIsArray($data, 'JSON-LD tidak valid: '.$json);
            $this->assertSame('https://schema.org', $data['@context']);

            return $data;
        }, $matches[1]);
    }

    public function test_titles_descriptions_and_canonical_use_page_names_and_app_url(): void
    {
        config(['app.url' => 'https://antaraya.com']);

        $home = $this->get('/')->assertOk()->assertSee('<title>ANTARAYA — Kemitraan Armada Motor Listrik</title>', false)
            ->assertSee('<link rel="canonical" href="https://antaraya.com/">', false)->getContent();
        $this->get('/pilihan-armada')->assertSee('<title>Pilihan Armada | ANTARAYA</title>', false)
            ->assertSee('<link rel="canonical" href="https://antaraya.com/pilihan-armada">', false);

        foreach (['/', '/tentang-kami', '/skema-simulasi', '/pilihan-armada', '/cara-kerja', '/faq-legalitas', '/syarat-disclaimer', '/kebijakan-privasi'] as $url) {
            $html = $url === '/' ? $home : $this->get($url)->getContent();
            $this->assertSame(1, preg_match('#<meta name="description" content="([^"]+)">#', $html, $match), $url);
            $description = html_entity_decode($match[1], ENT_QUOTES | ENT_HTML5);
            $this->assertLessThanOrEqual(155, mb_strlen($description), $url);
            $this->assertStringNotContainsString('{', $description, $url);
            $this->assertStringNotContainsStringIgnoringCase('investasi', $description, $url);
        }

        $this->assertStringContainsString('Biaya kemitraan Rp18.000.000 (DP Rp7.500.000)', html_entity_decode($this->get('/skema-simulasi')->getContent()));
    }

    public function test_json_ld_organization_breadcrumb_and_faq_are_valid(): void
    {
        config(['app.url' => 'https://antaraya.com']);

        $home = $this->jsonLd($this->get('/')->getContent());
        $this->assertSame(['Organization'], array_column($home, '@type'));
        $organization = $home[0];
        foreach (['name', 'legalName', 'url', 'logo', 'telephone', 'email', 'address'] as $field) {
            $this->assertNotEmpty($organization[$field] ?? null, "Organization.{$field}");
        }
        $this->assertSame('ANTARAYA', $organization['name']);
        $this->assertSame('PT Jalur Arah Nusantara', $organization['legalName']);
        $this->assertSame('https://antaraya.com/', $organization['url']);
        $this->assertSame('+6285113776262', $organization['telephone']);
        $this->assertSame('PostalAddress', $organization['address']['@type']);

        $faqPage = $this->jsonLd($this->get('/faq-legalitas')->getContent());
        $this->assertSame(['Organization', 'BreadcrumbList', 'FAQPage'], array_column($faqPage, '@type'));
        $this->assertSame('https://antaraya.com/faq-legalitas', $faqPage[1]['itemListElement'][1]['item']);
        $this->assertCount(count(config('content.faq-legal.sections.faq.items')), $faqPage[2]['mainEntity']);
        foreach ($faqPage[2]['mainEntity'] as $question) {
            $this->assertSame('Question', $question['@type']);
            $this->assertNotSame('', $question['name']);
            $this->assertSame($question['acceptedAnswer']['text'], strip_tags($question['acceptedAnswer']['text']));
            $this->assertStringNotContainsString('{', $question['name'].$question['acceptedAnswer']['text']);
        }

        $this->assertSame(['Organization', 'BreadcrumbList'], array_column($this->jsonLd($this->get('/cara-kerja')->getContent()), '@type'));
    }

    public function test_noindex_on_preview_and_admin(): void
    {
        $this->actingAsAdmin();
        $this->get(URL::temporarySignedRoute('admin.preview.page', now()->addMinute(), ['page' => 'home']))
            ->assertSee('<meta name="robots" content="noindex, nofollow, noarchive">', false);
        $this->get(route('admin.settings.index'))->assertSee('noindex, nofollow', false);
    }

    public function test_robots_txt_and_sitemap_use_app_url_and_last_publish_time(): void
    {
        config(['app.url' => 'https://antaraya.com']);

        $this->get('/robots.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSeeInOrder(['User-agent: *', 'Disallow: /admin', 'Disallow: /_styleguide', 'Sitemap: https://antaraya.com/sitemap.xml'], false);

        $publishedAt = now()->subDays(3)->startOfSecond();
        $fleet = \App\Models\Page::where('slug', 'fleet')->firstOrFail();
        $fleet->forceFill(['seo_published_at' => $publishedAt->copy()->subDay()])->save();
        $fleet->sections()->update(['published_at' => $publishedAt->copy()->subDays(2)]);
        $section = $fleet->sections()->firstOrFail();
        $section->forceFill(['published_at' => $publishedAt])->save();

        $xml = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $this->assertNotFalse($xml);
        $entries = [];
        foreach ($xml->url as $url) {
            $entries[(string) $url->loc] = (string) $url->lastmod;
        }
        $this->assertArrayHasKey('https://antaraya.com/', $entries);
        $this->assertArrayHasKey('https://antaraya.com/pilihan-armada', $entries);
        $this->assertSame($publishedAt->toAtomString(), $entries['https://antaraya.com/pilihan-armada']);
    }

    public function test_cached_pages_render_with_the_database_cache_store(): void
    {
        // Sama seperti lokal/production: store database menserialisasi isi cache.
        config(['cache.default' => 'database']);

        foreach (['/', '/skema-simulasi', '/faq-legalitas', '/kebijakan-privasi'] as $url) {
            $first = $this->get($url)->assertOk()->getContent();
            $second = $this->get($url)->assertOk()->getContent(); // dari cache

            $strip = fn (string $html) => preg_replace('/nonce="[^"]+"|\'nonce-[^\']+\'/', '', $html);
            $this->assertSame($strip($first), $strip($second), $url);
            $this->assertStringNotContainsString('__PHP_Incomplete_Class', $second);
        }

        // Entri lama yang berisi objek (sebelum perbaikan) dihitung ulang, bukan error.
        \Illuminate\Support\Facades\Cache::forever(\App\Services\PublicPageCache::PREFIX.'home', ['sections' => new \Illuminate\Support\HtmlString('rusak')]);
        $this->get('/')->assertOk();
    }

    public function test_public_page_cache_is_cleared_after_publish(): void
    {
        $cache = app(\App\Services\PublicPageCache::class);
        $this->get('/pilihan-armada')->assertOk();
        $this->assertTrue($cache->has('fleet'));

        // Cache Laravel 13 tidak membuka objek (cache.serializable_classes = false):
        // data yang disimpan harus tetap utuh tanpa kelas apa pun.
        $cached = \Illuminate\Support\Facades\Cache::get(\App\Services\PublicPageCache::PREFIX.'fleet');
        $this->assertEquals($cached, unserialize(serialize($cached), ['allowed_classes' => false]));

        // Query string (kalkulator) tidak pernah di-cache.
        $this->get('/skema-simulasi?kelas=maxi')->assertOk();
        $this->assertFalse($cache->has('schemes'));

        $this->actingAsAdmin();
        $content = config('content.fleet.sections.page-header');
        $this->patch(route('admin.pages.sections.update', ['fleet', 'page-header']), ['is_active' => 1, 'content' => [...$content, 'title' => 'Judul Armada Baru']])
            ->assertSessionHasNoErrors();
        $this->patch(route('admin.content.publish', ['fleet', 'page-header']))->assertSessionHasNoErrors();
        $this->assertFalse($cache->has('fleet'));
        $this->get('/pilihan-armada')->assertSee('Judul Armada Baru');

        // Settings (mis. analytics/partnership) ikut membuang cache.
        $this->assertTrue($cache->has('fleet'));
        $this->setting('contact', 'email', 'baru@antaraya.com', 'email');
        $this->assertFalse($cache->has('fleet'));
    }

    public function test_error_pages_500_and_503_render_without_database_queries(): void
    {
        foreach (['500' => 'Error 500', '503' => 'Error 503'] as $code => $eyebrow) {
            $queries = 0;
            \Illuminate\Support\Facades\DB::listen(function () use (&$queries) {
                $queries++;
            });

            $html = view("errors.{$code}")->render();

            $this->assertSame(0, $queries, "errors.{$code}");
            $this->assertStringContainsString($eyebrow, $html);
            $this->assertStringContainsString('assets/css/pages/errors/404.css', $html);
            $this->assertStringContainsString('<meta name="robots" content="noindex, nofollow">', $html);
        }
    }

    public function test_hero_image_is_preloaded_with_high_priority(): void
    {
        $html = $this->get('/')->getContent();
        $this->assertMatchesRegularExpression('#<link rel="preload" as="image" href="[^"]+motor-maxi-polytron\.webp[^"]*" fetchpriority="high">#', $html);
        $this->assertMatchesRegularExpression('#ca-hero__image--center"[^>]+fetchpriority="high"#s', $html);
        $this->assertDoesNotMatchRegularExpression('#ca-hero__image[^>]+loading="lazy"#s', $html);
    }

    public function test_every_whatsapp_link_has_source_and_audience(): void
    {
        foreach (['/', '/tentang-kami', '/skema-simulasi', '/pilihan-armada', '/cara-kerja', '/faq-legalitas'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            preg_match_all('#<a [^>]*href="https://wa\.me/[^"]*"[^>]*>#', $html, $links);
            $this->assertNotEmpty($links[0], $url);

            foreach ($links[0] as $link) {
                $this->assertMatchesRegularExpression('#data-wa-source="[a-z-]+\.[a-z0-9-]+"#', $link, "{$url}: {$link}");
                $this->assertMatchesRegularExpression('#data-wa-audience="(mitra|driver|umum)"#', $link, "{$url}: {$link}");
            }
        }
    }
}
