<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\SettingsService;
use App\Support\PublicNavigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PublicLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_navigation_only_lists_pages_that_exist(): void
    {
        $this->assertSame(['Beranda', 'Skema & Simulasi', 'Pilihan Armada', 'Cara Kerja'], array_column(PublicNavigation::items('main'), 'label'));
        $this->assertSame([], PublicNavigation::items('legal'));

        Route::get('/kebijakan-privasi', fn () => '')->name('privacy');
        Route::getRoutes()->refreshNameLookups();

        $this->assertSame(['Kebijakan Privasi'], array_column(PublicNavigation::items('legal'), 'label'));
        $this->get('/')->assertSee('Skema &amp; Simulasi', false)->assertSee('Kebijakan Privasi');
    }

    public function test_header_floating_and_footer_link_to_whatsapp(): void
    {
        $html = $this->get('/')->assertOk()->assertSee('Konsultasi Gratis')->getContent();

        foreach (['global.header', 'global.floating', 'global.footer'] as $source) {
            $this->assertMatchesRegularExpression('#href="https://wa\.me/6285113776262\?text=[^"]+"[^>]*data-wa-source="'.preg_quote($source).'"#', $html);
        }
    }

    public function test_contact_and_taglines_come_from_settings(): void
    {
        $this->get('/')
            ->assertSee('Solusi Mitra Punya Bisnis Armada &amp; Driver Punya Motor Usaha Tanpa DP', false)
            ->assertSee('Gajah Mada Tower Lt. 19-03, Jl. Gajah Mada No. 19, Jakarta Pusat');

        app(SettingsService::class)->setMany(['contact.whatsapp' => null, 'footer.tagline' => 'Tagline lain'], User::first() ?? User::factory()->create());

        $this->get('/')->assertSee('Tagline lain')->assertDontSee('wa.me')->assertDontSee('Konsultasi Gratis');
    }

    public function test_styleguide_is_not_registered_outside_local(): void
    {
        $this->get('/_styleguide')->assertNotFound();
    }

    public function test_styleguide_renders_the_partnership_section(): void
    {
        $this->view('pages.styleguide.index')
            ->assertSee('Rp1.267.500')
            ->assertSee('Belum tercapai dalam masa tenor 18 bulan')
            ->assertSee('Biaya kemitraan Rp18.000.000 dengan DP Rp7.500.000, masa kemitraan 5 tahun, kuota hingga 50 unit.')
            ->assertSee('&lt;b&gt;tebal&lt;/b&gt;', false)
            ->assertSee('data-wa-source="styleguide.partnership"', false);
    }
}
