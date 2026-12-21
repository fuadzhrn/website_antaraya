<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\PartnershipSettingsService;
use App\Services\PartnershipTextService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PartnershipTextTest extends TestCase
{
    use RefreshDatabase;

    private const EXPECTED = [
        'masa_kemitraan' => '5 tahun',
        'biaya_kemitraan' => 'Rp18.000.000',
        'dp_kemitraan' => 'Rp7.500.000',
        'kuota_unit' => '50 unit',
        'biaya_bi_checking' => 'menyesuaikan ketentuan',
        'setoran_swap_min' => 'Rp50.000',
        'setoran_swap_max' => 'Rp55.000',
        'setoran_swap_acuan' => 'Rp50.000',
        'setoran_baas_min' => 'Rp60.000',
        'setoran_baas_max' => 'Rp65.000',
        'setoran_baas_acuan' => 'Rp60.000',
        'setoran_maxi_min' => 'Rp65.000',
        'setoran_maxi_max' => 'Rp75.000',
        'setoran_maxi_acuan' => 'Rp70.000',
        'persen_penyedia_motor' => '35%',
        'persen_mitra' => '50%',
        'hari_operasional' => '26 hari',
        'tenor_bulan' => '18 bulan',
        'driver_aktif_default' => '3 driver',
        'persen_antaraya' => '50%',
    ];

    /** @return iterable<string, array{string, string}> */
    public static function placeholders(): iterable
    {
        foreach (self::EXPECTED as $key => $value) {
            yield $key => [$key, $value];
        }
    }

    #[DataProvider('placeholders')]
    public function test_every_placeholder(string $key, string $expected): void
    {
        $this->assertSame("Nilai: {$expected}.", partnership_text("Nilai: {{$key}}."));
    }

    public function test_the_list_above_covers_every_available_placeholder(): void
    {
        $this->assertSame(array_keys(self::EXPECTED), array_keys(app(PartnershipTextService::class)->replacements()));
    }

    public function test_example_sentence_from_the_project_brief(): void
    {
        $this->assertSame(
            'Biaya kemitraan Rp18.000.000 dengan DP Rp7.500.000 untuk 50 unit.',
            partnership_text('Biaya kemitraan {biaya_kemitraan} dengan DP {dp_kemitraan} untuk {kuota_unit}.'),
        );
    }

    public function test_unknown_placeholder_is_kept_and_logged_once_per_request(): void
    {
        Log::spy();

        $this->assertSame('{biaya_rahasia} dan {biaya_rahasia}', partnership_text('{biaya_rahasia} dan {biaya_rahasia}'));
        partnership_text('Lagi: {biaya_rahasia}');
        partnership_text('Beda: {lainnya}');

        Log::shouldHaveReceived('warning')->twice();
        Log::shouldHaveReceived('warning')->with('Placeholder teks kemitraan tidak dikenal.', ['placeholder' => 'biaya_rahasia'])->once();
    }

    public function test_text_without_known_syntax_is_left_alone(): void
    {
        Log::spy();

        $this->assertSame('a { b } {} {Kuota} { kuota_unit }', partnership_text('a { b } {} {Kuota} { kuota_unit }'));
        $this->assertSame('', partnership_text(''));

        Log::shouldNotHaveReceived('warning');
    }

    public function test_html_and_scripts_are_escaped(): void
    {
        $this->assertSame(
            '&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt; &lt;b&gt;DP Rp7.500.000&lt;/b&gt;',
            partnership_text('<script>alert("x")</script> <b>DP {dp_kemitraan}</b>'),
        );
        $this->assertSame('{&lt;img src=x&gt;}', partnership_text('{<img src=x>}'));
    }

    public function test_replacement_values_are_escaped_too(): void
    {
        config(['site-settings.groups.partnership.fields.biaya_bi_checking.empty_text' => '<b>menyusul</b>']);

        $this->assertSame('&lt;b&gt;menyusul&lt;/b&gt;', partnership_text('{biaya_bi_checking}'));
    }

    public function test_only_published_values_are_used(): void
    {
        $admin = User::factory()->create();
        $partnership = app(PartnershipSettingsService::class);
        $partnership->saveDraft([...$partnership->published(), 'kuota_unit' => 40, 'persen_mitra' => 33.33], $admin);

        $this->assertSame('50 unit', partnership_text('{kuota_unit}'));

        $partnership->publish($admin);

        $this->assertSame('40 unit, 66,67%', partnership_text('{kuota_unit}, {persen_antaraya}'));
    }
}
