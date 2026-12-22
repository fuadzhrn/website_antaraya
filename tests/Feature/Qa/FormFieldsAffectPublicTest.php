<?php

namespace Tests\Feature\Qa;

use App\Models\PageSection;
use App\Services\SettingsService;
use App\Support\CmsPages;
use Illuminate\Support\Facades\Cache;

/**
 * Setiap field teks konten section (yang diedit lewat form admin) harus
 * tampil di halaman publik. Caranya: semua field diisi penanda unik, semua
 * section diaktifkan, lalu HTML dicek. Pengecualian hanya field bersyarat.
 */
class FormFieldsAffectPublicTest extends QaTestCase
{
    /** Kunci yang bukan teks tampil (pilihan, ikon, path, dsb.). */
    private const NOT_TEXT = ['type', 'target', 'audience', 'class', 'icon', 'key', 'path', 'media_id', 'is_active'];

    /** Field yang memang hanya tampil pada kondisi tertentu. */
    private const CONDITIONAL = [
        // Pesan WhatsApp hanya dipakai bila tipe CTA = whatsapp (form menyembunyikannya).
        'home.hero: primary_cta.message',
        'home.partnership-summary: cta.message',
        // Teks alt hanya tampil bila gambarnya ada (bawaan kosong).
        '#^home\.ecosystem: (apps|brands)\.\d+\.logo\.alt$#',
        'schemes.page-header: image.alt',
        'how-it-works.page-header: image.alt',
        'faq-legal.page-header: image.alt',
        // Section dokumen legalitas tampil hanya bila ada dokumen.
        '#^faq-legal\.legal-documents: #',
        // Catatan draf hanya di preview admin; bagian analytics hanya bila ID analytics terisi.
        'privacy.content: draft_note',
        'privacy.content: analytics_body',
    ];

    public function test_every_text_field_is_rendered_on_the_public_page(): void
    {
        $missing = [];
        $counter = 0;

        foreach (config('cms.pages') as $slug => $pageConfig) {
            $url = CmsPages::publicUrl($slug);
            $markers = [];

            foreach (array_keys($pageConfig['sections']) as $sectionKey) {
                $mark = function (array $values, string $prefix) use (&$mark, &$markers, &$counter, $slug, $sectionKey) {
                    foreach ($values as $key => $value) {
                        $name = $prefix === '' ? (string) $key : "{$prefix}.{$key}";

                        if (is_array($value)) {
                            $values[$key] = $mark($value, $name);
                        } elseif (! in_array((string) $key, self::NOT_TEXT, true) && (is_string($value) || $value === null)) {
                            $values[$key] = 'ZQX'.(++$counter).'Q';
                            $markers[$values[$key]] = "{$slug}.{$sectionKey}: {$name}";
                        }
                    }

                    return $values;
                };

                PageSection::whereHas('page', fn ($query) => $query->where('slug', $slug))
                    ->where('section_key', $sectionKey)
                    ->update(['content' => json_encode($mark(config("content.{$slug}.sections.{$sectionKey}", []), '')), 'is_active' => true]);
            }

            Cache::flush();
            app(SettingsService::class)->forgetCache();
            $html = (string) $this->get(parse_url((string) $url, PHP_URL_PATH) ?? '/')->assertOk()->getContent();

            foreach ($markers as $marker => $field) {
                if (! str_contains($html, $marker) && ! $this->isConditional($field)) {
                    $missing[] = $field;
                }
            }
        }

        $this->assertSame([], $missing, 'Field form yang tidak berpengaruh ke tampilan publik');
    }

    private function isConditional(string $field): bool
    {
        foreach (self::CONDITIONAL as $rule) {
            if ($rule === $field || (str_starts_with($rule, '#') && preg_match($rule, $field))) {
                return true;
            }
        }

        return false;
    }
}
