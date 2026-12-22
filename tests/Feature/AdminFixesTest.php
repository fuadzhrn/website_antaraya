<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\User;
use App\Services\ContentWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Perbaikan admin: impor media, gambar saat ini, dashboard, published_at, tabel BEP. */
class AdminFixesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('public');

        $this->admin = User::factory()->create();
        $this->admin->forceFill(['role' => 'admin', 'is_active' => true])->save();
    }

    private function section(string $slug, string $key): PageSection
    {
        return Page::where('slug', $slug)->firstOrFail()->sections()->where('section_key', $key)->firstOrFail();
    }

    public function test_import_media_is_idempotent_and_fills_only_empty_images(): void
    {
        // Gambar pilihan admin di Banner Utama (kiri) tidak boleh ditimpa.
        $chosen = Media::query()->forceCreate(['original_name' => 'pilihan.webp', 'file_name' => 'pilihan.webp', 'file_path' => 'media/pilihan.webp', 'mime_type' => 'image/webp', 'file_size' => 10, 'alt_text' => 'Pilihan']);
        Storage::disk('public')->put('media/pilihan.webp', 'x');
        $hero = $this->section('home', 'hero');
        $hero->content = ['image_left' => ['media_id' => $chosen->id, 'alt' => 'Pilihan admin', 'path' => 'assets/images/fleet/driver-penumpang.webp']];
        $hero->save();

        $this->artisan('antaraya:import-media')->assertSuccessful();

        $imported = Media::where('original_name', 'like', 'assets/images/%')->get();
        $this->assertCount(8, $imported); // 8 gambar bawaan unik di fleet/home/about
        $this->assertSame('Motor listrik kelas MAXI', $imported->firstWhere('original_name', 'assets/images/fleet/motor-maxi-polytron.webp')->alt_text);
        $this->assertMatchesRegularExpression('#^media/\d{4}/\d{2}/[0-9a-f-]{36}\.webp$#', $imported->first()->file_path);

        $hubArmada = $imported->firstWhere('original_name', 'assets/images/home/hub-armada.webp');
        Storage::disk('public')->assertExists(preg_replace('/\.webp$/', '-600.webp', $hubArmada->file_path));

        $hero->refresh();
        $this->assertSame($chosen->id, $hero->content['image_left']['media_id']);
        $this->assertSame($imported->firstWhere('original_name', 'assets/images/fleet/motor-maxi-polytron.webp')->id, $hero->content['image_center']['media_id']);
        $this->assertSame('Pilihan admin', $hero->content['image_left']['alt']);

        $classes = $this->section('fleet', 'classes')->content['items'];
        $this->assertCount(3, $classes);
        $this->assertNotNull($classes[0]['image']['media_id']);
        $this->assertSame('Kelas BaaS / Menengah', $classes[1]['name']);

        // Dijalankan ulang: tidak ada media/perubahan baru.
        $mediaCount = Media::count();
        $updatedAt = $this->section('fleet', 'classes')->updated_at;
        $this->artisan('antaraya:import-media')->expectsOutputToContain('Media baru: 0')->assertSuccessful();
        $this->assertSame($mediaCount, Media::count());
        $this->assertEquals($updatedAt, $this->section('fleet', 'classes')->updated_at);

        // Website memakai media + srcset dari versi kecil yang ikut diimpor.
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString(Storage::disk('public')->url($hubArmada->file_path), $html);
        $this->assertMatchesRegularExpression('#srcset="[^"]*-600\.webp 600w#', $html);
    }

    public function test_import_also_fills_existing_drafts(): void
    {
        $section = $this->section('home', 'why-electric');
        app(ContentWorkflowService::class)->saveDraft($section, [...config('content.home.sections.why-electric'), 'title' => 'Draft baru'], true, $this->admin);

        $this->artisan('antaraya:import-media')->assertSuccessful();

        $section->refresh();
        $this->assertNotNull($section->draft_content['image']['media_id']);
        $this->assertSame('Draft baru', $section->draft_content['title']);
        $this->assertNotNull($section->content['image']['media_id']);
    }

    public function test_editor_shows_the_image_currently_on_the_website(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.pages.sections.edit', ['home', 'partnership-summary']))->assertOk()
            ->assertSee('Gambar saat ini')
            ->assertSee('assets/images/home/hub-armada.webp', false);

        $this->artisan('antaraya:import-media');
        $media = Media::where('original_name', 'assets/images/home/hub-armada.webp')->firstOrFail();

        $this->get(route('admin.pages.sections.edit', ['home', 'partnership-summary']))
            ->assertSee(Storage::disk('public')->url($media->file_path), false);

        // Header FAQ tanpa gambar: dinyatakan jelas.
        $this->get(route('admin.pages.sections.edit', ['faq-legal', 'page-header']))
            ->assertSee('tidak ada, bagian ini tampil tanpa gambar');
    }

    public function test_dashboard_shows_drafts_partnership_draft_and_recent_activity(): void
    {
        $this->actingAs($this->admin);
        $section = $this->section('fleet', 'classes');
        app(ContentWorkflowService::class)->saveDraft($section, config('content.fleet.sections.classes'), true, $this->admin);
        $this->patch(route('admin.settings.partnership.draft'), ['partnership' => [...app(\App\Services\PartnershipSettingsService::class)->published(), 'kuota_unit' => 40, 'masa_kemitraan' => 4]]);

        $this->get(route('admin.dashboard'))->assertOk()
            ->assertDontSee('Status Implementasi')
            ->assertDontSee('Editor konten akan tersedia')
            ->assertSee('1 section')
            ->assertSee(route('admin.pages.sections.edit', ['fleet', 'classes']), false)
            ->assertSee('Kelas Motor — Pilihan Armada')
            ->assertSee('2 angka')
            ->assertSee('Aktivitas Terakhir')
            ->assertSee('Simpan draft angka kemitraan')
            ->assertSee('Simpan draft section Kelas Motor — Pilihan Armada');

    }

    public function test_initial_content_has_a_publish_time(): void
    {
        $this->assertSame(0, PageSection::whereNull('published_at')->count());
        $this->assertSame(0, Page::whereNull('seo_published_at')->count());

        $this->actingAs($this->admin);
        $this->get(route('admin.pages.sections.edit', ['home', 'hero']))->assertDontSee('waktu publish belum tercatat');
        $this->get(route('admin.seo.edit', 'home'))->assertDontSee('waktu publish belum tercatat');
    }

    public function test_bep_column_uses_two_short_lines(): void
    {
        $this->actingAs($this->admin);

        $html = $this->get(route('admin.settings.index'))->assertOk()->getContent();
        $this->assertStringContainsString('<th scope="col" class="ca-admin-partnership-examples__bep">Estimasi BEP</th>', $html);
        $this->assertMatchesRegularExpression('#<span class="ca-admin-partnership-examples__line">Belum tercapai dalam masa tenor 18 bulan</span>\s*<small class="ca-admin-partnership-examples__line" title="Minimal \d+ driver aktif untuk BEP dalam masa tenor">Minimal \d+ driver</small>#', $html);
    }
}
