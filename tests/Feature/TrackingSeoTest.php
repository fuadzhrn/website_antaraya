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
        preg_match('#<script type="application/json" id="ca-analytics-config">(.*?)</script>#s', $html, $match);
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
