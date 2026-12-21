<?php

namespace Tests\Feature;

use App\Models\ContentRevision;
use App\Models\Media;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\User;
use App\Services\MediaUsageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Kerangka admin generik: simpan draft, repeater, publish, preview. */
class SectionEditorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'is_active' => true])->save();
        $this->actingAs($admin);
    }

    private function section(string $key): PageSection
    {
        return Page::where('slug', 'home')->sole()->sections()->where('section_key', $key)->sole();
    }

    /** @param array<string, mixed> $content */
    private function save(string $key, array $content, int $isActive = 1): TestResponse
    {
        return $this->patch(route('admin.pages.sections.update', ['home', $key]), [
            'is_active' => $isActive,
            'content' => [...config("content.home.sections.{$key}"), ...$content],
        ]);
    }

    private function preview(): TestResponse
    {
        return $this->get(URL::temporarySignedRoute('admin.preview.page', now()->addMinute(), ['page' => 'home']));
    }

    public function test_all_pages_and_sections_are_seeded_in_order(): void
    {
        $this->assertSame(array_keys(config('cms.pages')), Page::orderBy('id')->pluck('slug')->all());
        $this->assertSame(
            ['hero', 'key-figures', 'advantages', 'why-electric', 'partnership-summary', 'ecosystem', 'closing-cta'],
            Page::where('slug', 'home')->sole()->sections()->ordered()->pluck('section_key')->all(),
        );
        $this->assertFalse($this->section('ecosystem')->is_active);
    }

    public function test_only_built_pages_have_an_editor_and_unbuilt_pages_stay_out_of_public_lists(): void
    {
        // Halaman terdaftar di config & database, tetapi belum punya route, presenter, dan Form Request.
        $page = ['slug' => 'contoh', 'name' => 'Halaman Contoh', 'route_name' => 'contoh'];
        config()->set('cms.pages.contoh', [...$page, 'sections' => []]);
        Page::first()->replicate()->forceFill($page)->save();

        $this->get(route('admin.pages.index'))->assertOk()->assertSee('Halaman Contoh')->assertSee('Editor belum tersedia');
        $this->get(route('admin.pages.show', 'home'))->assertOk()->assertSee('Banner Utama');
        $this->get('/admin/pages/contoh')->assertNotFound();
        $this->get('/admin/pages/home/sections/tidak-ada')->assertNotFound();
        $this->get(route('admin.seo.index'))->assertOk()->assertDontSee('Halaman Contoh');
        $this->get('/admin/seo/contoh')->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('contoh');
    }

    /** @return iterable<string, array{string}> */
    public static function sectionKeys(): iterable
    {
        foreach (['hero', 'key-figures', 'advantages', 'why-electric', 'partnership-summary', 'ecosystem', 'closing-cta'] as $key) {
            yield $key => [$key];
        }
    }

    #[DataProvider('sectionKeys')]
    public function test_every_form_opens_and_default_content_can_be_saved(string $key): void
    {
        $this->get(route('admin.pages.sections.edit', ['home', $key]))->assertOk()
            ->assertSee('{biaya_kemitraan}')->assertSee('Simpan draft');

        $this->save($key, [])->assertSessionHasNoErrors();
        $this->assertTrue($this->section($key)->hasDraft());
        $this->get(route('admin.pages.sections.edit', ['home', $key]))->assertOk()->assertSee('Publish');
    }

    public function test_draft_preview_publish_flow(): void
    {
        $this->save('closing-cta', ['title' => 'Judul draft {kuota_unit}'])->assertSessionHas('success');

        $this->get('/')->assertDontSee('Judul draft');
        $this->preview()->assertOk()->assertSee('Judul draft 50 unit')->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');

        $this->patch(route('admin.content.publish', ['home', 'closing-cta']))
            ->assertRedirect(route('admin.pages.sections.edit', ['home', 'closing-cta']));

        $this->get('/')->assertSee('Judul draft 50 unit');
        $this->assertSame(1, ContentRevision::count());
        $this->get(route('admin.content.revisions.index', ['home', 'closing-cta']))->assertOk();
    }

    public function test_discard_draft_returns_to_the_editor(): void
    {
        $this->save('closing-cta', ['title' => 'Dibuang']);

        $this->delete(route('admin.content.draft.discard', ['home', 'closing-cta']))
            ->assertRedirect(route('admin.pages.sections.edit', ['home', 'closing-cta']));
        $this->assertFalse($this->section('closing-cta')->hasDraft());
    }

    public function test_repeater_items_are_saved_in_submitted_order_and_reindexed(): void
    {
        $card = fn (string $title) => ['icon' => 'zap', 'title' => $title, 'text' => 'Isi'];

        $this->save('advantages', ['items' => [7 => $card('Kedua dulu'), 2 => $card('Lalu pertama')]])->assertSessionHasNoErrors();

        $this->assertSame(['Kedua dulu', 'Lalu pertama'], array_column($this->section('advantages')->draft_content['items'], 'title'));
        $this->assertTrue(array_is_list($this->section('advantages')->draft_content['items']));
    }

    public function test_repeater_limits(): void
    {
        $card = ['icon' => 'zap', 'title' => 'A', 'text' => 'B'];

        $this->save('advantages', ['items' => []])->assertSessionHasErrors('content.items');
        $this->save('advantages', ['items' => array_fill(0, 9, $card)])->assertSessionHasErrors('content.items');
        $this->save('advantages', ['items' => [[...$card, 'icon' => 'bukan-ikon', 'title' => '']]])
            ->assertSessionHasErrors(['content.items.0.icon', 'content.items.0.title']);
        $this->assertFalse($this->section('advantages')->hasDraft());

        // min 0: daftar yang dikosongkan tidak mengirim field sama sekali.
        $content = config('content.home.sections.ecosystem');
        unset($content['apps']);
        $this->patch(route('admin.pages.sections.update', ['home', 'ecosystem']), ['is_active' => 0, 'content' => $content])->assertSessionHasNoErrors();
        $this->assertSame([], $this->section('ecosystem')->draft_content['apps']);
    }

    /** @return iterable<string, array{array<string, mixed>, ?string}> */
    public static function ctas(): iterable
    {
        yield 'route' => [['type' => 'route', 'target' => 'schemes'], null];
        yield 'route tidak dikenal' => [['type' => 'route', 'target' => 'admin.dashboard'], 'target'];
        yield 'anchor halaman lain' => [['type' => 'anchor', 'target' => 'schemes#calculator'], null];
        yield 'anchor halaman ini' => [['type' => 'anchor', 'target' => '#advantages'], null];
        yield 'anchor tidak dikenal' => [['type' => 'anchor', 'target' => 'schemes#hero'], 'target'];
        yield 'url' => [['type' => 'url', 'target' => 'https://contoh.test/a'], null];
        yield 'url javascript' => [['type' => 'url', 'target' => 'javascript:alert(1)'], 'target'];
        yield 'target kosong' => [['type' => 'url', 'target' => ''], 'target'];
        yield 'whatsapp' => [['type' => 'whatsapp', 'audience' => 'driver'], null];
        yield 'whatsapp tanpa audiens' => [['type' => 'whatsapp'], 'audience'];
        yield 'jenis tidak dikenal' => [['type' => 'telepon'], 'type'];
    }

    /** @param array<string, mixed> $cta */
    #[DataProvider('ctas')]
    public function test_cta_validation(array $cta, ?string $errorField): void
    {
        $response = $this->save('closing-cta', ['cta' => ['label' => 'Tombol', ...$cta]]);

        $errorField ? $response->assertSessionHasErrors("content.cta.{$errorField}") : $response->assertSessionHasNoErrors();
    }

    public function test_media_library_image_wins_over_the_default_and_is_protected_while_in_a_draft(): void
    {
        $media = Media::create(['original_name' => 'a.png', 'file_name' => 'a.png', 'file_path' => 'media/a.png', 'mime_type' => 'image/png', 'file_size' => 1, 'width' => 10, 'height' => 20, 'alt_text' => 'Alt media']);
        $image = config('content.home.sections.hero.image_center');

        $this->save('hero', ['image_center' => [...$image, 'media_id' => 999]])->assertSessionHasErrors('content.image_center.media_id');
        $this->save('hero', ['image_center' => [...$image, 'path' => '../.env']])->assertSessionHasErrors('content.image_center.path');
        $this->save('hero', ['image_center' => [...$image, 'media_id' => $media->id, 'alt' => null]])->assertSessionHasNoErrors();

        $this->assertTrue(app(MediaUsageService::class)->isUsed($media));

        \Illuminate\Support\Facades\Storage::fake('public')->put('media/a.png', 'x');
        $this->preview()->assertSee('media/a.png')->assertSee('Alt media')->assertDontSee('motor-maxi-polytron');
        $this->get('/')->assertSee('motor-maxi-polytron');
    }

    public function test_hidden_section_disappears_after_publish(): void
    {
        $this->get('/')->assertSee('id="why-electric"', false);

        $this->save('why-electric', [], isActive: 0);
        $this->patch(route('admin.content.publish', ['home', 'why-electric']));

        $this->get('/')->assertDontSee('id="why-electric"', false);
    }

    public function test_guests_cannot_edit(): void
    {
        auth()->logout();

        $this->get(route('admin.pages.sections.edit', ['home', 'hero']))->assertRedirect(route('admin.login'));
        $this->save('hero', [])->assertRedirect(route('admin.login'));
    }
}
