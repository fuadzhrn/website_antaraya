<?php

namespace App\Support;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Teks panjang dari CMS (Markdown) menjadi HTML aman + daftar isi.
 *
 * HTML mentah di-escape dan link berbahaya dibuang, jadi admin hanya bisa
 * memakai format Markdown: ## judul, ### sub-judul, - daftar, **tebal**.
 */
class LongText
{
    public const ALLOWED_TAGS = ['h2', 'h3', 'h4', 'p', 'br', 'ul', 'ol', 'li', 'strong', 'em', 'a', 'blockquote', 'hr', 'code'];

    /** @return array{html: HtmlString, toc: array<int, array{id: string, label: HtmlString}>} */
    public static function render(string $markdown): array
    {
        $html = Str::markdown($markdown, ['html_input' => 'escape', 'allow_unsafe_links' => false]);
        // Judul halaman sudah <h1>; "# Judul" di isi diturunkan ke <h2>.
        $html = str_replace(['<h1>', '</h1>'], ['<h2>', '</h2>'], $html);
        // Lapisan kedua: hanya tag sederhana ini yang boleh lolos (gambar,
        // tabel, iframe, dll. dibuang meski dihasilkan Markdown).
        $html = strip_tags($html, self::ALLOWED_TAGS);

        $toc = [];
        $used = [];

        $html = preg_replace_callback('#<h2>(.*?)</h2>#s', function (array $match) use (&$toc, &$used) {
            $label = strip_tags($match[1]);
            $slug = 'bagian-'.Str::slug(html_entity_decode($label));
            $used[$slug] = ($used[$slug] ?? 0) + 1;
            $id = $used[$slug] > 1 ? "{$slug}-{$used[$slug]}" : $slug;

            $toc[] = ['id' => $id, 'label' => new HtmlString($label)];

            return "<h2 id=\"{$id}\">{$match[1]}</h2>";
        }, $html);

        return ['html' => new HtmlString($html), 'toc' => $toc];
    }
}
