<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\SettingsService;
use App\Support\PublicNavigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        config()->set('cms.navigation.main.belum-ada', 'Halaman Baru');

        $this->assertSame(
            ['Beranda', 'Tentang Kami', 'Skema & Simulasi', 'Pilihan Armada', 'Cara Kerja', 'FAQ & Legalitas'],
            array_column(PublicNavigation::items('main'), 'label'),
        );
        $this->assertSame(['Syarat & Disclaimer', 'Kebijakan Privasi'], array_column(PublicNavigation::items('legal'), 'label'));
    }

    public function test_legal_pages_are_linked_from_the_footer_only(): void
    {
        [$beforeFooter, $footer] = explode('<footer', $this->get('/')->assertOk()->getContent());

        foreach (['/syarat-disclaimer', '/kebijakan-privasi'] as $path) {
            $this->assertStringContainsString($path.'"', $footer);
            $this->assertStringNotContainsString($path.'"', $beforeFooter);
        }
    }

    public function test_empty_footer_rows_are_hidden_and_appear_once_filled(): void
    {
        $footer = fn () => explode('<footer', $this->get('/')->assertOk()->getContent())[1];

        $html = $footer();
        $this->assertStringContainsString('PT Jalur Arah Nusantara', $html);
        $this->assertStringContainsString('infomitra@antaraya.com', $html);
        foreach (['Pool / Hub Baterai', 'ca-footer__socials', 'menyusul'] as $hidden) {
            $this->assertStringNotContainsStringIgnoringCase($hidden, $html);
        }

        $admin = User::factory()->create();
        app(SettingsService::class)->setMany(['contact.pool_address' => 'Jl. Contoh No. 1', 'social.instagram' => 'https://instagram.com/contoh'], $admin);

        $html = $footer();
        $this->assertStringContainsString('Pool / Hub Baterai: Jl. Contoh No. 1', $html);
        $this->assertStringContainsString('href="https://instagram.com/contoh"', $html);
        $this->assertStringContainsString('aria-label="Instagram"', $html);
        $this->assertStringNotContainsString('aria-label="Facebook"', $html);

        app(SettingsService::class)->setMany(array_fill_keys(['contact.whatsapp', 'contact.email', 'contact.address', 'contact.pool_address', 'contact.website', 'footer.disclaimer'], null), $admin);

        $html = $footer();
        $this->assertStringNotContainsString('ca-footer__contact', $html);
        $this->assertStringNotContainsString('ca-footer__notice', $html);
    }

    public function test_sitemap_lists_all_eight_pages(): void
    {
        preg_match_all('#<loc>(.*?)</loc>#', $this->get('/sitemap.xml')->assertOk()->getContent(), $matches);

        $this->assertSame(
            ['', '/tentang-kami', '/skema-simulasi', '/pilihan-armada', '/cara-kerja', '/faq-legalitas', '/syarat-disclaimer', '/kebijakan-privasi'],
            array_map(fn (string $url) => rtrim((string) parse_url($url, PHP_URL_PATH), '/'), $matches[1]),
        );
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
