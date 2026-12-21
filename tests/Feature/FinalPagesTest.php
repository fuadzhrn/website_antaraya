<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\User;
use App\Presenters\Pages\AboutPresenter;
use App\Presenters\Pages\FaqLegalPresenter;
use App\Presenters\Pages\PrivacyPresenter;
use App\Services\MediaUsageService;
use App\Services\PartnershipSettingsService;
use App\Services\SettingsService;
use App\Support\LongText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Tentang Kami, FAQ & Legalitas, Syarat & Disclaimer, Kebijakan Privasi. */
class FinalPagesTest extends TestCase
{
    use RefreshDatabase;

    private const PDF = "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF\n";

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'is_active' => true])->save();
        $this->actingAs($admin);

        return $admin;
    }

    /** File sungguhan: UploadedFile::fake() menebak jenis dari nama, bukan dari isi. */
    private function pdf(string $name = 'nib.pdf', string $content = self::PDF): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'uji');
        file_put_contents($path, $content);
        $this->beforeApplicationDestroyed(fn () => @unlink($path));

        return new UploadedFile($path, $name, null, null, true);
    }

    /** @return iterable<string, array{string, string, array<int, string>}> */
    public static function pages(): iterable
    {
        yield 'about' => ['/tentang-kami', 'Tentang Kami', ['page-header', 'program-profile', 'ecosystem-roles', 'vision-pillars', 'closing-cta']];
        yield 'faq-legal' => ['/faq-legalitas', 'FAQ &amp; Legalitas', ['page-header', 'faq', 'general-disclaimer']];
        yield 'disclaimer' => ['/syarat-disclaimer', 'Syarat &amp; Disclaimer', ['content']];
        yield 'privacy' => ['/kebijakan-privasi', 'Kebijakan Privasi', ['content']];
    }

    /** @param array<int, string> $sections */
    #[DataProvider('pages')]
    public function test_sections_render_in_order_without_leftover_placeholders(string $url, string $name, array $sections): void
    {
        $response = $this->get($url)->assertOk()
            ->assertSee("<title>{$name} — ANTARAYA</title>", false)
            ->assertSee('<meta name="robots" content="index, follow">', false)
            ->assertSeeInOrder(array_map(fn (string $key) => "id=\"{$key}\"", $sections), false);

        $this->assertDoesNotMatchRegularExpression('/\{[a-z_]+\}/', $response->getContent());
        $this->assertStringNotContainsStringIgnoringCase('investasi', $response->getContent());
        $this->assertSame(1, substr_count($response->getContent(), '<h1'));
    }

    public function test_about_and_faq_follow_published_settings(): void
    {
        $partnership = app(PartnershipSettingsService::class);
        $admin = User::factory()->create();
        $partnership->saveDraft([...$partnership->published(), 'biaya_kemitraan' => 20_000_000, 'kuota_unit' => 40, 'persen_penyedia_motor' => 30], $admin);
        $partnership->publish($admin);

        $about = app(AboutPresenter::class)->sections();
        $this->assertStringContainsString('hingga 40 unit motor listrik dengan biaya kemitraan Rp20.000.000', (string) $about['program-profile']['mitra_text']);
        $this->assertStringContainsString('(40 unit)', (string) $about['ecosystem-roles']['items'][1]['text']);

        $faq = app(FaqLegalPresenter::class)->sections()['faq']['items'];
        $this->assertCount(5, $faq);
        $this->assertStringContainsString('Biaya kemitraan adalah Rp20.000.000', (string) $faq[1]['answer']);
        $this->assertStringContainsString('30% menjadi porsi penyedia motor', (string) $faq[4]['answer']);
    }

    public function test_faq_items_are_accessible_buttons_that_start_open(): void
    {
        $html = $this->get('/faq-legalitas')->assertOk()->assertSee('faq-accordion.js')->getContent();

        $this->assertSame(5, preg_match_all('/data-accordion-trigger aria-expanded="true" aria-controls="(faq-\d)"/', $html, $matches));
        foreach ($matches[1] as $id) {
            $this->assertStringContainsString("<div id=\"{$id}\"", $html);
        }
    }

    public function test_legal_documents_only_appear_once_active_and_filled(): void
    {
        Storage::fake('public');
        $section = Page::where('slug', 'faq-legal')->sole()->sections()->where('section_key', 'legal-documents')->sole();
        $this->assertFalse($section->is_active);

        $section->forceFill(['is_active' => true])->save();
        $this->get('/faq-legalitas')->assertDontSee('id="legal-documents"', false);

        $this->actingAsAdmin();
        $this->post(route('admin.media.store'), ['file' => $this->pdf(), 'alt_text' => 'NIB'])->assertSessionHasNoErrors();
        $media = Media::sole();

        $content = [...config('content.faq-legal.sections.legal-documents'), 'items' => [
            ['name' => 'NIB', 'number' => '123', 'note' => null, 'file_media_id' => $media->id],
            ['name' => 'Akta', 'number' => null, 'note' => 'Keterangan akta', 'file_media_id' => null],
        ]];
        $section->forceFill(['content' => $content])->save();

        $this->get('/faq-legalitas')
            ->assertSee('id="legal-documents"', false)
            ->assertSeeInOrder(['Terverifikasi', 'NIB', 'Nomor: 123', $media->url(), '(PDF, ', 'Akta', 'Keterangan akta'], false);
        // Akta tanpa berkas tidak boleh mengaku terverifikasi.
        $this->assertSame(1, substr_count($this->get('/faq-legalitas')->getContent(), 'Terverifikasi'));
        $this->assertTrue(app(MediaUsageService::class)->isUsed($media));
    }

    public function test_media_library_accepts_pdf_but_never_offers_it_as_an_image(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $this->post(route('admin.media.store'), ['file' => $this->pdf('kontrak.pdf'), 'alt_text' => 'Kontrak'])->assertSessionHasNoErrors();
        $pdf = Media::sole();
        $this->assertSame('application/pdf', $pdf->mime_type);

        $this->get(route('admin.media.index'))->assertOk()->assertDontSee('<img src="'.$pdf->url(), false);
        $this->get(route('admin.media.edit', $pdf))->assertOk()->assertSee('Buka dokumen');
        $this->get(route('admin.pages.sections.edit', ['about', 'page-header']))->assertOk()->assertDontSee('kontrak.pdf');
        $this->get(route('admin.settings.index'))->assertOk()->assertDontSee('kontrak.pdf');
        $this->get(route('admin.pages.sections.edit', ['faq-legal', 'legal-documents']))->assertOk()->assertSee('kontrak.pdf');

        // PDF hanya boleh diganti PDF; file lain yang mengaku PDF ditolak.
        $this->put(route('admin.media.replace', $pdf), ['file' => UploadedFile::fake()->image('foto.png')])->assertSessionHasErrors('file');
        $this->put(route('admin.media.replace', $pdf), ['file' => $this->pdf('baru.pdf')])->assertSessionHasNoErrors();
        $this->post(route('admin.media.store'), ['file' => $this->pdf('palsu.pdf', '<?php echo 1;'), 'alt_text' => 'x'])->assertSessionHasErrors('file');
        $this->post(route('admin.media.store'), ['file' => $this->pdf('halaman.html'), 'alt_text' => 'x'])->assertSessionHasErrors('file');
        $this->assertSame(1, Media::count());
    }

    public function test_long_text_escapes_html_and_builds_the_table_of_contents(): void
    {
        ['html' => $html, 'toc' => $toc] = LongText::render("# Satu & dua\n\n<script>alert(1)</script>\n\n[x](javascript:alert(1))\n\n## Sama\n\n### Sub\n\n## Sama");

        $this->assertStringNotContainsString('<script>', (string) $html);
        $this->assertStringNotContainsString('javascript:', (string) $html);
        $this->assertStringNotContainsString('<h1', (string) $html);
        $this->assertSame(['bagian-satu-dua', 'bagian-sama', 'bagian-sama-2'], array_column($toc, 'id'));
        $this->assertSame('Satu &amp; dua', (string) $toc[0]['label']);
    }

    public function test_privacy_analytics_part_depends_on_settings_and_contact_comes_from_settings(): void
    {
        $this->get('/kebijakan-privasi')->assertDontSee('Cookie dan analytics')
            ->assertSee('href="#bagian-kontak-perusahaan"', false)
            ->assertSeeInOrder(['id="bagian-kontak-perusahaan"', 'Perusahaan: PT Jalur Arah Nusantara', 'Email: infomitra@antaraya.com', 'WhatsApp: 0851-1377-6262'], false);

        [$group, $key] = explode('.', PrivacyPresenter::ANALYTICS_KEYS[0]);
        (new SiteSetting())->forceFill(['group' => $group, 'key' => $key, 'type' => 'text', 'value' => 'G-CONTOH'])->save();
        app(SettingsService::class)->forgetCache();

        $this->get('/kebijakan-privasi')->assertSee('href="#bagian-cookie-dan-analytics"', false)->assertSee('id="bagian-cookie-dan-analytics"', false);
    }

    public function test_privacy_draft_note_is_only_visible_in_the_admin_preview(): void
    {
        $note = 'Draf, perlu ditinjau klien atau ahli hukum';
        $this->get('/kebijakan-privasi')->assertDontSee($note);

        $this->actingAsAdmin();
        $this->get('/kebijakan-privasi')->assertDontSee($note);
        $this->get(URL::temporarySignedRoute('admin.preview.page', now()->addMinute(), ['page' => 'privacy']))->assertOk()->assertSee($note);
    }

    public function test_ecosystem_roles_accept_three_or_four_parties(): void
    {
        $this->actingAsAdmin();
        $content = config('content.about.sections.ecosystem-roles');
        $this->assertSame(['ANTARAYA', 'Mitra', 'Driver'], array_column($content['items'], 'title'));

        foreach ([2 => false, 3 => true, 4 => true, 5 => false] as $count => $valid) {
            $items = array_map(fn (int $index) => $content['items'][$index % 3], range(0, $count - 1));
            $response = $this->patch(route('admin.pages.sections.update', ['about', 'ecosystem-roles']), ['is_active' => 1, 'content' => [...$content, 'items' => $items]]);

            $valid ? $response->assertSessionHasNoErrors() : $response->assertSessionHasErrors('content.items');
        }
    }

    public function test_every_admin_form_opens_and_default_content_can_be_saved(): void
    {
        $this->actingAsAdmin();

        foreach (['about', 'faq-legal', 'disclaimer', 'privacy'] as $slug) {
            foreach (array_keys(config("cms.pages.{$slug}.sections")) as $key) {
                $this->get(route('admin.pages.sections.edit', [$slug, $key]))->assertOk();
                $this->patch(route('admin.pages.sections.update', [$slug, $key]), ['is_active' => 1, 'content' => config("content.{$slug}.sections.{$key}")])
                    ->assertSessionHasNoErrors();
            }
        }
    }
}
