<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use App\Presenters\Pages\SchemesPresenter;
use App\Services\PartnershipSettingsService;
use App\Services\SettingsService;
use App\Services\SimulationFormatterService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SchemesPageTest extends TestCase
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

    /** Teks semua elemen data-money="$key" di halaman (harus seragam). */
    private function money(TestResponse $response, string $key): string
    {
        preg_match_all('/data-money="'.$key.'">([^<]+)</', $response->getContent(), $matches);
        $this->assertNotEmpty($matches[1], $key);
        $this->assertCount(1, array_unique($matches[1]), $key);

        return $matches[1][0];
    }

    public function test_sections_render_in_order_without_leftover_placeholders(): void
    {
        $response = $this->get('/skema-simulasi')->assertOk()
            ->assertSeeInOrder(['id="page-header"', 'id="partnership-structure"', 'id="calculator"', 'id="driver-earnings"', 'id="disclaimer"', 'id="battery-bi-checking"', 'id="closing-cta"'], false)
            ->assertSee('<title>Skema &amp; Simulasi — ANTARAYA</title>', false)
            ->assertSee('Rp18.000.000')
            ->assertSeeInOrder(['Rp50.000 - Rp55.000', 'Rp180.000', 'Rp75.000 - Rp80.000'])
            ->assertSee('data-wa-source="schemes.calculator"', false);

        $visible = preg_replace('#<script\b.*?</script>#s', '', $response->getContent());
        $this->assertDoesNotMatchRegularExpression('/\{[a-z_]+\}|\[(kelas|setoran|driver|pendapatan)\]/', $visible);
        $this->assertStringNotContainsStringIgnoringCase('investasi', $visible);
    }

    /** @return iterable<string, array{string}> */
    public static function classes(): iterable
    {
        yield 'swap' => ['swap'];
        yield 'baas' => ['baas'];
        yield 'maxi' => ['maxi'];
    }

    #[DataProvider('classes')]
    public function test_server_rendered_result_equals_the_calculator(string $kelas): void
    {
        $partnership = app(PartnershipSettingsService::class);
        $calculator = $partnership->publishedCalculator();
        $expected = $calculator->calculate($kelas, $calculator->setoranAcuan($kelas), $partnership->published()['driver_aktif_default']);

        $response = $this->get('/skema-simulasi'.($kelas === 'swap' ? '' : "?kelas={$kelas}"))->assertOk();

        foreach (['setoran_harian', 'laba_kotor', 'porsi_penyedia', 'laba_bersih', 'bagian_antaraya', 'bagian_mitra', 'porsi_penyedia_harian', 'laba_bersih_harian', 'bagian_antaraya_harian', 'bagian_mitra_harian', 'pendapatan_mitra_bulanan', 'total_selama_tenor'] as $key) {
            $this->assertSame(app(SimulationFormatterService::class)->formatRupiah($expected[$key]), $this->money($response, $key), $key);
        }

        $response->assertSee("data-output=\"bep\">{$expected['estimasi_bep_bulan']} bulan<", false);
    }

    public function test_shared_url_is_rendered_and_bep_outside_the_tenor_is_explained(): void
    {
        $response = $this->get('/skema-simulasi?kelas=maxi&setoran=75000&driver=1')->assertOk();

        $this->assertSame('Rp75.000', $this->money($response, 'setoran_harian'));
        $response->assertSee('Belum tercapai dalam masa tenor 18 bulan')->assertSee('Minimal 2 driver aktif untuk BEP dalam masa tenor')
            ->assertSee(rawurlencode('kelas MAXI / Flagship, setoran Rp75.000/hari, 1 driver aktif, estimasi bagian mitra Rp633.750/bulan'), false);
    }

    /** @return iterable<string, array{string, array{string, int, int}}> */
    public static function urls(): iterable
    {
        yield 'tanpa parameter' => ['', ['swap', 50_000, 3]];
        yield 'kelas tidak dikenal' => ['kelas=premium&driver=5', ['swap', 50_000, 5]];
        yield 'kelas berupa array' => ['kelas[]=maxi', ['swap', 50_000, 3]];
        yield 'setoran milik kelas lain' => ['kelas=maxi&setoran=50000', ['maxi', 70_000, 3]];
        yield 'setoran bukan kelipatan' => ['setoran=50500', ['swap', 50_000, 3]];
        yield 'setoran bukan angka' => ['setoran=abc', ['swap', 50_000, 3]];
        yield 'driver di atas kuota' => ['driver=51', ['swap', 50_000, 3]];
        yield 'driver nol' => ['driver=0', ['swap', 50_000, 3]];
        yield 'driver pecahan' => ['driver=1.5', ['swap', 50_000, 3]];
        yield 'semua valid' => ['kelas=baas&setoran=62000&driver=50', ['baas', 62_000, 50]];
    }

    /** @param array{string, int, int} $expected */
    #[DataProvider('urls')]
    public function test_invalid_url_values_fall_back_to_defaults(string $query, array $expected): void
    {
        parse_str($query, $parameters);
        request()->query->replace($parameters);

        $this->assertSame($expected, array_values(app(SchemesPresenter::class)->sections()['calculator']['state']));
    }

    public function test_figures_distribution_and_fee_follow_published_settings(): void
    {
        $sections = app(SchemesPresenter::class)->sections();
        $this->assertSame(['35%', '32,5%', '32,5%'], array_column($sections['partnership-structure']['distribution'], 'display'));
        $this->assertSame('Menyesuaikan ketentuan administrasi perusahaan', (string) $sections['battery-bi-checking']['fee']);

        $this->publish(['persen_penyedia_motor' => 40, 'persen_mitra' => 60, 'biaya_bi_checking' => 1_500_000, 'setoran_swap_acuan' => 50_500]);

        $sections = app(SchemesPresenter::class)->sections();
        $this->assertSame([40, 24, 36], array_column($sections['partnership-structure']['distribution'], 'value'));
        $this->assertSame('Rp1.500.000', (string) $sections['battery-bi-checking']['fee']);
        $this->assertSame(1, $sections['calculator']['classes']['swap']['step']);
        $this->assertSame(50_500, $sections['calculator']['state']['setoran']);
    }

    public function test_page_works_without_a_whatsapp_number(): void
    {
        app(SettingsService::class)->setMany(['contact.whatsapp' => null], User::factory()->create());

        $this->get('/skema-simulasi')->assertOk()->assertDontSee('data-calculator-whatsapp', false);
    }

    public function test_every_admin_form_opens_and_default_content_can_be_saved(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'is_active' => true])->save();
        $this->actingAs($admin);

        foreach (array_keys(config('cms.pages.schemes.sections')) as $key) {
            $this->get(route('admin.pages.sections.edit', ['schemes', $key]))->assertOk();
            $this->patch(route('admin.pages.sections.update', ['schemes', $key]), ['is_active' => 1, 'content' => config("content.schemes.sections.{$key}")])
                ->assertSessionHasNoErrors();
        }

        $this->assertSame(7, Page::where('slug', 'schemes')->sole()->sections()->whereNotNull('draft_content')->count());
    }
}
