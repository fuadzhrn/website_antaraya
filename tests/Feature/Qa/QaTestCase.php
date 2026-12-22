<?php

namespace Tests\Feature\Qa;

use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Dasar test QA (Tahap 7): database berisi seeder (konten bawaan), dan
 * HTML tiap halaman publik diambil sekali per test lalu diurai dengan DOM.
 */
abstract class QaTestCase extends TestCase
{
    use RefreshDatabase;

    /** URL 8 halaman publik (CLAUDE.md 5A). */
    public const PAGES = [
        '/',
        '/tentang-kami',
        '/skema-simulasi',
        '/pilihan-armada',
        '/cara-kerja',
        '/faq-legalitas',
        '/syarat-disclaimer',
        '/kebijakan-privasi',
    ];

    /** @var array<string, string> */
    private array $htmlCache = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function html(string $url): string
    {
        return $this->htmlCache[$url] ??= (string) $this->get($url)->assertOk()->getContent();
    }

    protected function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8"?>'.$html, LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return new DOMXPath($document);
    }

    /** Teks yang terlihat/terbaca: isi elemen + alt gambar + aria-label di dalamnya. */
    protected function accessibleName(\DOMElement $element): string
    {
        $name = trim((string) $element->getAttribute('aria-label'));

        if ($name !== '') {
            return $name;
        }

        $text = trim(preg_replace('/\s+/u', ' ', $element->textContent) ?? '');

        if ($text !== '') {
            return $text;
        }

        foreach ($element->getElementsByTagName('img') as $image) {
            if (trim($image->getAttribute('alt')) !== '') {
                return trim($image->getAttribute('alt'));
            }
        }

        foreach ($element->getElementsByTagName('svg') as $svg) {
            if (trim($svg->getAttribute('aria-label')) !== '') {
                return trim($svg->getAttribute('aria-label'));
            }
        }

        return '';
    }
}
