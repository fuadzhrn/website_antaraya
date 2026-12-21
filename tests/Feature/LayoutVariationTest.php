<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Page;
use App\Models\User;
use App\Presenters\Pages\SchemesPresenter;
use App\Services\SettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Tahap 4E: header per halaman, gambar ilustrasi, Open Graph, dan 404. */
class LayoutVariationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function hideSection(string $page, string $key): void
    {
        Page::where('slug', $page)->sole()->sections()->where('section_key', $key)->sole()->forceFill(['is_active' => false])->save();
    }

    /** @return iterable<string, array{string, string}> */
    public static function headers(): iterable
    {
        yield 'about' => ['/tentang-kami', 'ca-about-header'];
        yield 'schemes' => ['/skema-simulasi', 'ca-schemes-header'];
        yield 'fleet' => ['/pilihan-armada', 'ca-fleet-header'];
        yield 'how-it-works' => ['/cara-kerja', 'ca-steps-header'];
        yield 'faq-legal' => ['/faq-legalitas', 'ca-help-header'];
    }

    #[DataProvider('headers')]
    public function test_each_page_has_its_own_header(string $url, string $class): void
    {
        $html = $this->get($url)->assertOk()->assertSee($class, false)->assertDontSee('ca-page-header', false)->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertSame(1, substr_count($html, 'id="page-header"'));
    }

    /** @return iterable<string, array{string}> */
    public static function publicPages(): iterable
    {
        foreach (['/', '/tentang-kami', '/skema-simulasi', '/pilihan-armada', '/cara-kerja', '/faq-legalitas', '/syarat-disclaimer', '/kebijakan-privasi', '/tidak-ada'] as $url) {
            yield $url => [$url];
        }
    }

    #[DataProvider('publicPages')]
    public function test_every_page_has_a_share_image(string $url): void
    {
        $response = $this->get($url)
            ->assertSee('<meta property="og:image:width" content="1200">', false)
            ->assertSee('<meta property="og:image:height" content="630">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false);

        $this->assertMatchesRegularExpression('#property="og:image" content="https?://[^"]+/assets/images/og/og-default\.jpg#', $response->getContent());
    }

    public function test_admin_can_replace_the_share_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('media/og.jpg', 'x');
        $media = (new Media)->forceFill(['original_name' => 'og.jpg', 'file_name' => 'og.jpg', 'file_path' => 'media/og.jpg', 'mime_type' => 'image/jpeg', 'file_size' => 1, 'width' => 1000, 'height' => 500]);
        $media->save();
        app(SettingsService::class)->setMany(['seo.og_image' => $media->id], User::factory()->create());

        $this->get('/')
            ->assertSee('/media/og.jpg">', false)
            ->assertSee('<meta property="og:image:width" content="1000">', false)
            ->assertDontSee('og-default.jpg', false);
    }

    public function test_unknown_address_shows_the_custom_404_page(): void
    {
        $this->get('/tidak-ada')->assertNotFound()
            ->assertSee('Sepertinya Anda salah belok')
            ->assertSee('404-salah-belok.webp', false)
            ->assertSee('data-wa-source="errors.404"', false)
            ->assertSee('href="'.route('home').'"', false)
            ->assertSee('noindex', false);
    }

    /** Setiap gambar ilustrasi wajib berketerangan. */
    #[DataProvider('publicPages')]
    public function test_every_ai_image_carries_an_illustration_label(string $url): void
    {
        $html = $this->get($url)->getContent();

        preg_match_all('#<img[^>]+assets/images/(?:about|home|errors)/[^>]+>#', $html, $images);
        preg_match_all('#<figure\b.*?</figure>#s', $html, $figures);
        $labelled = array_filter($figures[0], fn (string $figure) => preg_match('#assets/images/(?:about|home|errors)/#', $figure) && str_contains($figure, '>Ilustrasi</figcaption>'));

        $this->assertCount(count($images[0]), $labelled);

        foreach ($images[0] as $image) {
            $this->assertMatchesRegularExpression('/alt="[^"]+"/', $image);
            $this->assertMatchesRegularExpression('/width="\d+"\s+height="\d+"/', $image);
        }
    }

    public function test_home_images_offer_a_small_version_and_stay_within_600_pixels(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        foreach (['tukar-baterai', 'hub-armada'] as $name) {
            $this->assertMatchesRegularExpression("#max-width: 600px\"\s*>\s*<img\s+src=\"[^\"]+/{$name}\.webp[^>]+srcset=\"[^\"]+/{$name}-600\.webp[^\"]* 600w, [^\"]+/{$name}\.webp[^\"]* 1200w\"[^>]+loading=\"lazy\"#", $html);
        }
    }

    public function test_scheme_figures_move_to_the_header(): void
    {
        $figures = app(SchemesPresenter::class)->sections()['page-header']['figures'];

        $this->assertSame(['Rp18.000.000', 'Rp7.500.000', '50 unit', '5 tahun'], array_map(fn ($figure) => (string) $figure['value'], $figures));
        $this->assertSame(4, substr_count($this->get('/skema-simulasi')->getContent(), 'class="ca-stat-item"'));
    }

    public function test_calculator_only_overlaps_a_visible_header(): void
    {
        $this->get('/skema-simulasi')->assertSee('ca-schemes-header--overlap', false)->assertSee('ca-calculator-section--overlap', false);

        $this->hideSection('schemes', 'page-header');
        $this->get('/skema-simulasi')->assertOk()->assertDontSee('ca-calculator-section--overlap', false);
    }

    public function test_fleet_chips_link_to_each_class(): void
    {
        $response = $this->get('/pilihan-armada')->assertOk();

        foreach (['swap' => 'SWAP', 'baas' => 'BAAS', 'maxi' => 'MAXI'] as $class => $label) {
            $response->assertSee("<a href=\"#kelas-{$class}\">{$label}</a>", false)->assertSee("id=\"kelas-{$class}\"", false);
        }

        $this->hideSection('fleet', 'classes');
        $this->get('/pilihan-armada')->assertOk()->assertDontSee('#kelas-', false);
    }

    public function test_closing_cta_offers_the_calculator_except_on_the_schemes_page(): void
    {
        foreach (['/' => 'home', '/tentang-kami' => 'about', '/skema-simulasi' => 'schemes', '/pilihan-armada' => 'fleet', '/cara-kerja' => 'how-it-works'] as $url => $slug) {
            $closing = explode('<footer', explode('id="closing-cta"', $this->get($url)->assertOk()->getContent())[1])[0];

            $this->assertStringContainsString('SIAP MEMULAI?', $closing);
            $this->assertStringContainsString("data-wa-source=\"{$slug}.closing-cta\"", $closing);
            $this->assertSame($slug !== 'schemes', str_contains($closing, 'href="'.route('schemes').'#calculator"'), $slug);
        }
    }

    public function test_footer_separates_navigation_and_information(): void
    {
        $this->get('/')->assertSeeInOrder(['<footer', 'Navigasi</h3>', '>Beranda<', '>FAQ &amp; Legalitas<', 'Informasi</h3>', '>Syarat &amp; Disclaimer<', '>Kebijakan Privasi<', 'Kontak</h3>'], false);
    }

    public function test_help_card_needs_a_whatsapp_number(): void
    {
        $this->get('/faq-legalitas')->assertSee('Masih ada pertanyaan?')->assertSee('data-wa-source="faq-legal.help"', false);

        app(SettingsService::class)->setMany(['contact.whatsapp' => null], User::factory()->create());
        $this->get('/faq-legalitas')->assertOk()->assertDontSee('Masih ada pertanyaan?');
    }
}
