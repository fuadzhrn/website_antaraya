<?php

namespace Tests\Feature\Qa;

/** B3–B5: isi konten, aksesibilitas dasar, dan format link WhatsApp. */
class ContentAndAccessibilityTest extends QaTestCase
{
    public function test_no_unreplaced_placeholders_or_forbidden_words(): void
    {
        foreach ([...self::PAGES, '/halaman-tidak-ada'] as $page) {
            $html = $page === '/halaman-tidak-ada' ? (string) $this->get($page)->getContent() : $this->html($page);

            preg_match_all('/\{[a-z][a-z0-9_]*\}/', $html, $placeholders);
            $this->assertSame([], array_values(array_unique($placeholders[0])), "{$page}: placeholder tidak terganti");

            foreach (['investasi', 'lorem', 'carasset', 'todo'] as $word) {
                $this->assertDoesNotMatchRegularExpression('/\b'.$word.'\b/i', $html, "{$page}: kata \"{$word}\"");
            }
        }
    }

    public function test_basic_accessibility(): void
    {
        foreach (self::PAGES as $page) {
            $html = $this->html($page);
            $xpath = $this->xpath($html);

            $this->assertMatchesRegularExpression('/^<!DOCTYPE html>\s*<html lang="id">/i', $html, $page);
            $this->assertSame(1, $xpath->query('//h1')->length, "{$page}: jumlah <h1>");

            $previous = 0;
            foreach ($xpath->query('//h1 | //h2 | //h3 | //h4 | //h5 | //h6') as $heading) {
                $level = (int) substr($heading->nodeName, 1);
                $this->assertLessThanOrEqual($previous + 1, $level, "{$page}: heading melompat ke <{$heading->nodeName}> \"".trim($heading->textContent).'"');
                $previous = $level;
            }

            foreach ($xpath->query('//img') as $image) {
                $this->assertTrue($image->hasAttribute('alt'), "{$page}: <img src=\"{$image->getAttribute('src')}\"> tanpa alt");
            }

            foreach ($xpath->query('//a | //button') as $control) {
                $this->assertNotSame('', $this->accessibleName($control), "{$page}: <{$control->nodeName}> tanpa teks/aria-label: ".$control->ownerDocument->saveHTML($control));
            }
        }
    }

    public function test_whatsapp_links_are_well_formed(): void
    {
        foreach (self::PAGES as $page) {
            $links = $this->xpath($this->html($page))->query('//a[contains(@href, "wa.me")]');
            $this->assertGreaterThan(0, $links->length, $page);

            foreach ($links as $link) {
                $href = $link->getAttribute('href');
                $this->assertMatchesRegularExpression('#^https://wa\.me/62\d{8,13}\?text=[^&\s]+$#', $href, "{$page}: {$href}");
                $this->assertSame('_blank', $link->getAttribute('target'), "{$page}: {$href}");
                $this->assertContains('noopener', explode(' ', $link->getAttribute('rel')), "{$page}: {$href}");
                $this->assertNotSame('', $link->getAttribute('data-wa-source'), "{$page}: {$href}");
            }
        }
    }

    public function test_pages_contain_nothing_the_content_security_policy_would_block(): void
    {
        $admin = \App\Models\User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'is_active' => true])->save();

        $pages = [...self::PAGES, '/halaman-tidak-ada', '/admin/login'];
        $adminPages = ['/admin', '/admin/settings', '/admin/media', '/admin/seo', '/admin/pages/home', '/admin/pages/schemes/sections/calculator', '/admin/pages/faq-legal/sections/faq', '/admin/media/create', '/admin/seo/home', '/admin/profile'];

        foreach ([...$pages, ...$adminPages] as $url) {
            if (in_array($url, $adminPages, true)) {
                $this->actingAs($admin);
            }

            $response = $this->get($url);
            $this->assertContains($response->status(), [200, 404], $url);
            preg_match("#'nonce-([^']+)'#", (string) $response->headers->get('Content-Security-Policy'), $nonce);
            $xpath = $this->xpath((string) $response->getContent());

            foreach ($xpath->query('//script') as $script) {
                $src = $script->getAttribute('src');
                if ($src !== '') {
                    $this->assertStringStartsWith(url('/').'/', $src, "{$url}: script luar {$src}");
                } else {
                    $this->assertSame($nonce[1] ?? null, $script->getAttribute('nonce'), "{$url}: script inline tanpa nonce");
                }
            }

            foreach ($xpath->query('//*[@*[starts-with(name(), "on")]] | //style') as $element) {
                $this->fail("{$url}: <{$element->nodeName}> inline handler/style block akan diblokir CSP");
            }

            foreach ($xpath->query('//img[@src] | //link[@href][@rel="stylesheet"] | //iframe | //object | //embed') as $element) {
                $source = $element->getAttribute('src') ?: $element->getAttribute('href');
                $this->assertMatchesRegularExpression('#^('.preg_quote(url('/'), '#').'/|/|data:)#', $source, "{$url}: sumber luar {$source}");
            }

            foreach ($xpath->query('//*[@href or @action]') as $element) {
                $this->assertStringNotContainsStringIgnoringCase('javascript:', $element->getAttribute('href').$element->getAttribute('action'), $url);
            }
        }
    }
}
