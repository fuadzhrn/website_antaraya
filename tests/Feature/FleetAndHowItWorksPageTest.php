<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use App\Presenters\Pages\FleetPresenter;
use App\Presenters\Pages\HowItWorksPresenter;
use App\Services\PartnershipSettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FleetAndHowItWorksPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /** @param array<string, int|float|null> $values */
    private function publish(array $values): void
    {
        $partnership = app(PartnershipSettingsService::class);
        $admin = User::factory()->create();
        $partnership->saveDraft([...$partnership->published(), ...$values], $admin);
        $partnership->publish($admin);
    }

    private function actingAsAdmin(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'is_active' => true])->save();
        $this->actingAs($admin);
    }

    /** @return iterable<string, array{string, string, array<int, string>}> */
    public static function pages(): iterable
    {
        yield 'fleet' => ['/pilihan-armada', 'Pilihan Armada', ['page-header', 'classes', 'visual-disclaimer', 'why-electric-fleet', 'closing-cta']];
        yield 'how-it-works' => ['/cara-kerja', 'Cara Kerja', ['page-header', 'partnership-steps', 'service-coverage', 'closing-cta']];
    }

    /** @param array<int, string> $sections */
    #[DataProvider('pages')]
    public function test_sections_render_in_order_without_leftover_placeholders(string $url, string $name, array $sections): void
    {
        $response = $this->get($url)->assertOk()
            ->assertSee("<title>{$name} — ANTARAYA</title>", false)
            ->assertSeeInOrder(array_map(fn (string $key) => "id=\"{$key}\"", $sections), false);

        $this->assertDoesNotMatchRegularExpression('/\{[a-z_]+\}|\[kelas\]/', $response->getContent());
        $this->assertStringNotContainsStringIgnoringCase('investasi', $response->getContent());
    }

    public function test_class_cards_follow_published_deposits(): void
    {
        $this->publish(['setoran_swap_min' => 48_000, 'setoran_maxi_max' => 80_000, 'kuota_unit' => 40]);

        $sections = app(FleetPresenter::class)->sections();
        $items = $sections['classes']['items'];

        $this->assertSame(['SWAP', 'BAAS', 'MAXI'], array_column($items, 'badge'));
        $this->assertSame(['Rp48.000 - Rp55.000', 'Rp60.000 - Rp65.000', 'Rp65.000 - Rp80.000'], array_column($items, 'deposit'));
        $this->assertStringContainsString('kuota 40 unit', (string) $sections['closing-cta']['subtitle']);
    }

    public function test_each_class_card_asks_about_its_own_class_and_limits_the_image_width(): void
    {
        $response = $this->get('/pilihan-armada')->assertOk();

        foreach (['Kelas Komuter / Swap', 'Kelas BaaS / Menengah', 'Kelas Maxi / Flagship'] as $name) {
            $response->assertSee(rawurlencode("motor listrik {$name}."), false);
        }

        $this->assertSame(3, substr_count($response->getContent(), 'data-wa-source="fleet.classes"'));
        // Setengah lebar file: 596, 1200, dan 618 piksel.
        $response->assertSeeInOrder(['max-width: 298px', 'max-width: 600px', 'max-width: 309px'], false);
    }

    public function test_steps_follow_published_settings(): void
    {
        $this->publish(['biaya_kemitraan' => 20_000_000, 'dp_kemitraan' => 8_000_000, 'masa_kemitraan' => 6, 'kuota_unit' => 40, 'setoran_swap_min' => 48_000, 'setoran_maxi_max' => 80_000]);

        $steps = app(HowItWorksPresenter::class)->sections()['partnership-steps']['items'];

        $this->assertSame('Melunasi biaya kemitraan Rp20.000.000 (DP awal Rp8.000.000) untuk masa kemitraan 6 tahun dengan kuota 40 unit.', (string) $steps[0]['text']);
        $this->assertStringContainsString('(Rp48.000 - Rp80.000/hari)', (string) $steps[4]['text']);
    }

    /** @return iterable<string, array{string, string, int, int, int}> slug, section, jumlah bawaan, min, max */
    public static function repeaters(): iterable
    {
        yield 'kelas motor' => ['fleet', 'classes', 3, 1, 6];
        yield 'keunggulan' => ['fleet', 'why-electric-fleet', 4, 1, 8];
        yield 'langkah' => ['how-it-works', 'partnership-steps', 5, 5, 5];
        yield 'layanan' => ['how-it-works', 'service-coverage', 3, 1, 6];
    }

    #[DataProvider('repeaters')]
    public function test_repeater_counts_stay_within_limits(string $slug, string $section, int $default, int $min, int $max): void
    {
        $this->actingAsAdmin();
        $content = config("content.{$slug}.sections.{$section}");
        $this->assertCount($default, $content['items']);

        foreach ([$min - 1 => false, $min => true, $max => true, $max + 1 => false] as $count => $valid) {
            $items = array_map(fn (int $index) => $content['items'][$index % $default], $count > 0 ? range(0, $count - 1) : []);
            $response = $this->patch(route('admin.pages.sections.update', [$slug, $section]), ['is_active' => 1, 'content' => [...$content, 'items' => $items]]);

            $valid ? $response->assertSessionHasNoErrors() : $response->assertSessionHasErrors('content.items');
        }
    }

    public function test_every_admin_form_opens_and_default_content_can_be_saved(): void
    {
        $this->actingAsAdmin();

        foreach (['fleet' => 5, 'how-it-works' => 4] as $slug => $count) {
            foreach (array_keys(config("cms.pages.{$slug}.sections")) as $key) {
                $this->get(route('admin.pages.sections.edit', [$slug, $key]))->assertOk();
                $this->patch(route('admin.pages.sections.update', [$slug, $key]), ['is_active' => 1, 'content' => config("content.{$slug}.sections.{$key}")])
                    ->assertSessionHasNoErrors();
            }

            $this->assertSame($count, Page::where('slug', $slug)->sole()->sections()->whereNotNull('draft_content')->count());
        }
    }
}
