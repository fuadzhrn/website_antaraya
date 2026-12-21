<?php

namespace Tests\Feature;

use App\Models\User;
use App\Presenters\Pages\HomePresenter;
use App\Services\PartnershipSettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_sections_render_in_order_with_partnership_values(): void
    {
        $response = $this->get('/')->assertOk()
            ->assertSeeInOrder(['id="hero"', 'id="key-figures"', 'id="advantages"', 'id="why-electric"', 'id="partnership-summary"', 'id="closing-cta"'], false)
            ->assertDontSee('id="ecosystem"', false)
            ->assertSeeInOrder(['50 unit', 'Rp7.500.000', '50 : 50', 'Tanpa DP'])
            ->assertSee('biaya kemitraan Rp18.000.000 dan DP Rp7.500.000 untuk masa kemitraan 5 tahun')
            ->assertSee('data-wa-source="home.hero"', false)
            ->assertSee('data-wa-source="home.closing-cta"', false);

        $this->assertDoesNotMatchRegularExpression('/\{[a-z_]+\}/', $response->getContent());
        $this->assertStringNotContainsStringIgnoringCase('investasi', $response->getContent());
    }

    public function test_page_also_works_before_the_cms_is_seeded(): void
    {
        \App\Models\Page::query()->delete();

        $this->get('/')->assertOk()->assertSee('id="hero"', false)->assertDontSee('id="ecosystem"', false);
    }

    public function test_figures_follow_published_settings(): void
    {
        $partnership = app(PartnershipSettingsService::class);
        $admin = User::factory()->create();
        $partnership->saveDraft([...$partnership->published(), 'persen_mitra' => 52.5, 'kuota_unit' => 40], $admin);
        $partnership->publish($admin);

        $figures = app(HomePresenter::class)->sections()['key-figures']['figures'];

        $this->assertSame(['40 unit', 'Rp7.500.000', '52,5 : 47,5', 'Tanpa DP'], array_map(fn ($figure) => (string) $figure['value'], $figures));
    }

    public function test_simulation_buttons_open_the_calculator(): void
    {
        $sections = app(HomePresenter::class)->sections();
        $this->assertSame(route('schemes').'#calculator', $sections['hero']['primary_cta']['url']);
        $this->assertSame(route('schemes').'#calculator', $sections['partnership-summary']['cta']['url']);
    }

    public function test_hero_button_to_an_unbuilt_page_falls_back_to_the_summary(): void
    {
        \App\Models\Page::query()->delete();
        config()->set('cms-links.routes', [...config('cms-links.routes'), 'belum-ada']);
        config()->set('content.home.sections.hero.primary_cta', ['label' => 'Halaman baru', 'type' => 'route', 'target' => 'belum-ada']);

        $this->assertSame('#partnership-summary', app(HomePresenter::class)->sections()['hero']['primary_cta']['url']);
    }

    public function test_default_content_uses_placeholders_instead_of_partnership_numbers(): void
    {
        $content = json_encode(config('content.home'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        foreach (['18.000.000', '7.500.000', '50 unit', '5 tahun', '75.000', '50%', '50 : 50'] as $number) {
            $this->assertStringNotContainsString($number, $content);
        }
    }
}
