<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\SiteSetting;
use App\Models\SiteSettingDraft;
use App\Models\User;
use App\Services\PartnershipSettingsService;
use App\Services\SettingsService;
use Database\Seeders\SiteSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PartnershipSettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteSettingSeeder::class);
        $this->admin = User::factory()->create(['name' => 'Admin Uji']);
        $this->admin->forceFill(['role' => 'admin', 'is_active' => true])->save();
        $this->actingAs($this->admin);
    }

    private function service(): PartnershipSettingsService
    {
        return app(PartnershipSettingsService::class);
    }

    /** @param array<string, mixed> $overrides */
    private function saveDraft(array $overrides = []): \Illuminate\Testing\TestResponse
    {
        return $this->patch(route('admin.settings.partnership.draft'), [
            'partnership' => [...$this->service()->published(), ...$overrides],
        ]);
    }

    public function test_defaults_match_the_project_brief(): void
    {
        $this->assertSame([
            'masa_kemitraan' => 5, 'biaya_kemitraan' => 18_000_000, 'dp_kemitraan' => 7_500_000, 'kuota_unit' => 50, 'biaya_bi_checking' => null,
            'setoran_swap_min' => 50_000, 'setoran_swap_max' => 55_000, 'setoran_swap_acuan' => 50_000,
            'setoran_baas_min' => 60_000, 'setoran_baas_max' => 65_000, 'setoran_baas_acuan' => 60_000,
            'setoran_maxi_min' => 65_000, 'setoran_maxi_max' => 75_000, 'setoran_maxi_acuan' => 70_000,
            'persen_penyedia_motor' => 35, 'persen_mitra' => 50, 'hari_operasional' => 26, 'tenor_bulan' => 18, 'driver_aktif_default' => 3,
        ], $this->service()->published());
    }

    public function test_defaults_apply_before_the_seeder_has_run(): void
    {
        SiteSetting::where('group', 'partnership')->delete();
        app(SettingsService::class)->forgetCache();

        $this->assertSame(18_000_000, $this->service()->published()['biaya_kemitraan']);
    }

    public function test_draft_does_not_change_published_values(): void
    {
        $this->saveDraft(['biaya_kemitraan' => 20_000_000])
            ->assertRedirect(route('admin.settings.index').'#partnership')
            ->assertSessionHas('success');

        app(SettingsService::class)->forgetCache();
        $this->assertSame(18_000_000, $this->service()->published()['biaya_kemitraan']);
        $this->assertSame(20_000_000, $this->service()->editorValues($this->service()->draft())['biaya_kemitraan']);
        $this->assertSame(43, $this->service()->publishedCalculator()->calculate('swap', 50_000, 1)['estimasi_bep_bulan']);
        $this->assertSame(48, $this->service()->draftCalculator()->calculate('swap', 50_000, 1)['estimasi_bep_bulan']);
    }

    public function test_settings_page_shows_example_results_from_the_draft(): void
    {
        $this->get(route('admin.settings.index'))->assertOk()
            ->assertSee('memakai nilai tayang')->assertSee('Rp1.267.500')
            ->assertSee('Belum tercapai dalam masa tenor 18 bulan')
            ->assertSee('Minimal 3 driver aktif untuk BEP dalam masa tenor');

        $this->saveDraft(['setoran_swap_acuan' => 55_000]);

        $this->get(route('admin.settings.index'))->assertOk()
            ->assertSee('memakai draft')->assertSee('Rp1.394.250')->assertDontSee('Rp1.267.500')
            ->assertSee('Publikasikan')->assertSee('Buang draft');
    }

    public function test_publish_applies_logs_old_and_new_values_and_clears_cache(): void
    {
        $this->service()->published(); // isi cache dengan nilai lama
        $this->saveDraft(['biaya_kemitraan' => '20000000', 'persen_mitra' => '52.5', 'biaya_bi_checking' => '1500000']);

        $this->patch(route('admin.settings.partnership.publish'))->assertSessionHas('success');

        $published = $this->service()->published();
        $this->assertSame([20_000_000, 52.5, 1_500_000], [$published['biaya_kemitraan'], $published['persen_mitra'], $published['biaya_bi_checking']]);
        $this->assertSame(0, SiteSettingDraft::count());

        $log = ActivityLog::where('event', PartnershipSettingsService::EVENT_PUBLISHED)->sole();
        $this->assertSame($this->admin->id, $log->causer_id);
        $this->assertEquals([
            'biaya_kemitraan' => ['old' => 18_000_000, 'new' => 20_000_000],
            'persen_mitra' => ['old' => 50, 'new' => 52.5],
            'biaya_bi_checking' => ['old' => null, 'new' => 1_500_000],
        ], $log->changes);

        $this->get(route('admin.settings.index'))->assertSee('Riwayat publikasi')->assertSee('Rp20.000.000')->assertSee('menyesuaikan ketentuan');
    }

    public function test_discard_removes_the_draft_and_keeps_published_values(): void
    {
        $this->saveDraft(['kuota_unit' => 40]);
        $this->delete(route('admin.settings.partnership.discard'))->assertSessionHas('success');

        $this->assertSame(0, SiteSettingDraft::count());
        $this->assertSame(50, $this->service()->published()['kuota_unit']);
        $this->assertSame(0, ActivityLog::where('event', PartnershipSettingsService::EVENT_PUBLISHED)->count());
    }

    public function test_publish_without_draft_reports_an_error(): void
    {
        $this->patch(route('admin.settings.partnership.publish'))->assertSessionHas('error');
    }

    public function test_draft_identical_to_published_is_not_stored(): void
    {
        $this->saveDraft()->assertSessionHas('info');
        $this->assertSame(0, SiteSettingDraft::count());
    }

    public function test_a_draft_that_became_invalid_cannot_be_published(): void
    {
        $this->saveDraft(['kuota_unit' => 40]);
        $draft = SiteSettingDraft::sole();
        $draft->values = [...$draft->values, 'kuota_unit' => 9_999];
        $draft->save();

        $this->patch(route('admin.settings.partnership.publish'))->assertSessionHas('error');
        $this->assertSame(50, $this->service()->published()['kuota_unit']);
    }

    /** @return iterable<string, array{array<string, mixed>, string}> */
    public static function invalidValues(): iterable
    {
        yield 'rupiah negatif' => [['biaya_kemitraan' => -1], 'biaya_kemitraan'];
        yield 'rupiah pecahan' => [['biaya_kemitraan' => '1000.5'], 'biaya_kemitraan'];
        yield 'persen di atas 100' => [['persen_mitra' => 101], 'persen_mitra'];
        yield 'persen tiga desimal' => [['persen_mitra' => '33.333'], 'persen_mitra'];
        yield 'hari 0' => [['hari_operasional' => 0], 'hari_operasional'];
        yield 'hari 32' => [['hari_operasional' => 32], 'hari_operasional'];
        yield 'tenor 61' => [['tenor_bulan' => 61], 'tenor_bulan'];
        yield 'kuota 501' => [['kuota_unit' => 501], 'kuota_unit'];
        yield 'wajib tetapi kosong' => [['kuota_unit' => ''], 'kuota_unit'];
        yield 'DP di atas biaya' => [['dp_kemitraan' => 18_000_001], 'dp_kemitraan'];
        yield 'acuan di bawah minimum' => [['setoran_swap_acuan' => 49_999], 'setoran_swap_min'];
        yield 'acuan di atas maksimum' => [['setoran_maxi_acuan' => 75_001], 'setoran_maxi_acuan'];
        yield 'driver bawaan di atas kuota' => [['driver_aktif_default' => 51], 'driver_aktif_default'];
        yield 'bukan angka' => [['masa_kemitraan' => ['x']], 'masa_kemitraan'];
    }

    /** @param array<string, mixed> $overrides */
    #[DataProvider('invalidValues')]
    public function test_invalid_draft_is_rejected(array $overrides, string $errorKey): void
    {
        $this->saveDraft($overrides)->assertSessionHasErrors([$errorKey], null, 'partnership');
        $this->assertSame(0, SiteSettingDraft::count());
    }

    public function test_validation_error_is_shown_with_the_field_label_and_old_input(): void
    {
        $this->followingRedirects()->saveDraft(['dp_kemitraan' => 19_000_000])
            ->assertSee('DP biaya kemitraan tidak boleh lebih besar dari Biaya kemitraan.')
            ->assertSee('value="19000000"', false);
    }

    public function test_optional_bi_checking_fee_may_be_empty(): void
    {
        $this->saveDraft(['biaya_bi_checking' => '', 'kuota_unit' => 45])->assertSessionHasNoErrors();
        $this->assertNull($this->service()->draft()->values['biaya_bi_checking']);
    }

    public function test_general_settings_form_saves_directly_and_cannot_touch_partnership(): void
    {
        $this->patch(route('admin.settings.update'), ['settings' => [
            'brand' => ['tagline' => 'Tagline baru'],
            'partnership' => ['biaya_kemitraan' => 1],
        ]])->assertSessionHasNoErrors();

        $this->assertSame('Tagline baru', app(SettingsService::class)->get('brand.tagline'));
        $this->assertSame(18_000_000, $this->service()->published()['biaya_kemitraan']);
        $this->assertSame(0, SiteSettingDraft::count());
    }

    public function test_guests_cannot_reach_the_partnership_routes(): void
    {
        auth()->logout();

        $this->patch(route('admin.settings.partnership.publish'))->assertRedirect(route('admin.login'));
        $this->patch(route('admin.settings.partnership.draft'))->assertRedirect(route('admin.login'));
    }
}
