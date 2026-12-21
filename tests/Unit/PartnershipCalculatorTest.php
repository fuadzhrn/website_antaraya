<?php

namespace Tests\Unit;

use App\Exceptions\PartnershipCalculationException;
use App\Services\PartnershipCalculator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Fixture yang sama diuji terhadap versi JavaScript di
 * tests/js/partnership-calculator.test.mjs.
 */
class PartnershipCalculatorTest extends TestCase
{
    /** @return array<string, mixed> */
    private static function fixture(): array
    {
        return json_decode(
            (string) file_get_contents(dirname(__DIR__).'/Fixtures/partnership-cases.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
    }

    /** @return iterable<string, array{array<string, mixed>, array<string, mixed>}> */
    public static function cases(): iterable
    {
        $fixture = self::fixture();

        foreach ($fixture['cases'] as $case) {
            yield $case['name'] => [[...$fixture['settings'], ...$case['settings']], $case];
        }
    }

    /**
     * @param array<string, mixed> $settings
     * @param array<string, mixed> $case
     */
    #[DataProvider('cases')]
    public function test_fixture_case(array $settings, array $case): void
    {
        $calculate = fn () => (new PartnershipCalculator($settings))->calculate(...array_values($case['input']));

        if (isset($case['error'])) {
            try {
                $calculate();
                $this->fail('Seharusnya melempar PartnershipCalculationException.');
            } catch (PartnershipCalculationException $e) {
                $this->assertSame($case['error'], $e->reason);
                $this->assertNotSame('', $e->getMessage());
            }

            return;
        }

        $this->assertSame($case['expected'], $calculate());
    }

    /** Contoh wajib di CLAUDE.md bagian 6, ditulis langsung (bukan dari fixture). */
    public function test_required_example_from_project_brief(): void
    {
        $calculator = new PartnershipCalculator(self::fixture()['settings']);

        $one = $calculator->calculate('swap', 50_000, 1);
        $this->assertSame([1_300_000, 455_000, 845_000, 422_500, 422_500], [
            $one['laba_kotor'], $one['porsi_penyedia'], $one['laba_bersih'], $one['bagian_mitra'], $one['bagian_antaraya'],
        ]);
        $this->assertSame([43, false, 3], [$one['estimasi_bep_bulan'], $one['bep_dalam_tenor'], $one['minimal_driver_bep_dalam_tenor']]);

        $three = $calculator->calculate('swap', 50_000, 3);
        $this->assertSame([1_267_500, 15, true], [$three['pendapatan_mitra_bulanan'], $three['estimasi_bep_bulan'], $three['bep_dalam_tenor']]);
    }
}
