<?php

namespace App\Services;

/**
 * Formats partnership numbers for display — Rupiah, plain integers, days,
 * months, years, units, drivers, and percentages, Indonesian style. This
 * service ONLY formats; it never computes, derives, or combines values.
 * null always stays null (never coerced to 0 or "Rp0").
 *
 * Deliberately number_format(), not PHP's intl NumberFormatter: the output
 * must be identical on every server ("Rp18.000.000" — intl inserts a
 * non-breaking space) and identical to the admin preview script
 * public/assets/admin/js/admin-numeric-preview.js.
 */
class SimulationFormatterService
{
    private const SUFFIXES = [
        'days' => 'hari',
        'months' => 'bulan',
        'years' => 'tahun',
        'units' => 'unit',
        'drivers' => 'driver',
    ];

    public function formatRupiah(?int $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return ($value < 0 ? '-' : '').'Rp'.number_format(abs($value), 0, ',', '.');
    }

    public function formatInteger(?int $value): ?string
    {
        return $value === null ? null : number_format($value, 0, ',', '.');
    }

    public function formatDays(?int $value): ?string
    {
        return $this->formatWithSuffix($value, 'days');
    }

    public function formatPercentage(int|float|null $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ',');

        return $trimmed.'%';
    }

    /**
     * Dispatch to the correct formatter based on a format string
     * ('rupiah'|'integer'|'percentage'|'days'|'months'|'years'|'units'|
     * 'drivers'). Returns null for an unrecognized/null format or a null
     * value.
     */
    public function displayValue(int|float|null $value, ?string $format): ?string
    {
        if ($value === null || $format === null) {
            return null;
        }

        return match ($format) {
            'rupiah' => $this->formatRupiah((int) $value),
            'percentage' => $this->formatPercentage($value),
            'integer' => $this->formatInteger((int) $value),
            'days', 'months', 'years', 'units', 'drivers' => $this->formatWithSuffix((int) $value, $format),
            default => null,
        };
    }

    private function formatWithSuffix(?int $value, string $format): ?string
    {
        return $value === null ? null : $this->formatInteger($value).' '.self::SUFFIXES[$format];
    }
}
