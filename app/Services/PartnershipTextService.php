<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

/**
 * Mengganti placeholder variabel kemitraan pada teks CMS, mis.
 * "DP {dp_kemitraan} untuk {kuota_unit}." -> "DP Rp7.500.000 untuk 50 unit."
 *
 * Nama placeholder = key grup settings `partnership` + persen_antaraya.
 * Selalu memakai nilai yang sudah tayang. Placeholder yang tidak dikenal
 * dibiarkan apa adanya dan dicatat di log sekali per request.
 *
 * Didaftarkan sebagai scoped singleton (AppServiceProvider).
 */
class PartnershipTextService
{
    private const PATTERN = '/\{([a-z0-9_]+)\}/';

    /** @var array<string, true> */
    private array $reported = [];

    public function __construct(private readonly PartnershipSettingsService $partnership)
    {
    }

    /**
     * Untuk Blade: {!! partnership_text($text) !!}. Teks di-escape DULU,
     * baru placeholder diganti dengan nilai yang juga di-escape, sehingga
     * hasilnya selalu aman ditampilkan tanpa escape lagi.
     */
    public function html(string $text): string
    {
        return $this->replace(e($text), fn (string $value) => e($value));
    }

    /** Teks polos (tanpa escape HTML), mis. untuk pesan WhatsApp. */
    public function plain(string $text): string
    {
        return $this->replace($text, fn (string $value) => $value);
    }

    /** @return array<string, string> placeholder => nilai siap tampil */
    public function replacements(): array
    {
        $values = $this->partnership->published();
        $replacements = [];

        foreach ($values as $key => $value) {
            $replacements[$key] = $this->partnership->display($key, $value);
        }

        $replacements['persen_antaraya'] = $this->partnership->display('persen_mitra', round(100 - $values['persen_mitra'], 2));

        return $replacements;
    }

    /** @param callable(string): string $prepare */
    private function replace(string $text, callable $prepare): string
    {
        if (preg_match(self::PATTERN, $text) !== 1) {
            return $text;
        }

        $replacements = $this->replacements();

        return (string) preg_replace_callback(self::PATTERN, function (array $match) use ($prepare, $replacements) {
            $value = $replacements[$match[1]] ?? null;

            if ($value === null) {
                $this->reportUnknown($match[1]);

                return $match[0];
            }

            return $prepare($value);
        }, $text);
    }

    private function reportUnknown(string $name): void
    {
        if (isset($this->reported[$name])) {
            return;
        }

        $this->reported[$name] = true;

        Log::warning('Placeholder teks kemitraan tidak dikenal.', ['placeholder' => $name]);
    }
}
