<?php

namespace App\Presenters\Pages;

use App\Models\Media;
use App\Services\CmsLinkService;
use App\Services\ContentService;
use App\Services\PartnershipSettingsService;
use App\Services\PartnershipTextService;
use Illuminate\Support\HtmlString;

/**
 * Menyiapkan data semua section satu halaman untuk view publik:
 * konten published (atau draft saat preview) di atas konten bawaan
 * config/content/{slug}.php, lalu setiap field diubah siap tampil:
 *
 * - teks   : HtmlString hasil partnership_text() — sudah di-escape dan
 *            placeholder sudah diganti; tampilkan dengan {{ }} biasa.
 *            Teks kosong menjadi null.
 * - CTA    : hasil CmsLinkService::resolve(), atau null (tombol disembunyikan)
 * - gambar : {src, alt, width, height}, atau null
 *
 * Halaman tertentu menambah data dari settings lewat extend().
 */
abstract class PagePresenter
{
    /** Field teks berupa kode, atau Markdown yang diolah LongText di presenter. */
    private const RAW_KEYS = ['icon', 'class', 'body', 'analytics_body', 'contact_body'];

    public function __construct(
        protected readonly ContentService $content,
        protected readonly PartnershipTextService $text,
        protected readonly PartnershipSettingsService $partnership,
        protected readonly CmsLinkService $links,
    ) {
    }

    abstract public function slug(): string;

    /**
     * @param 'published'|'preview' $version ditentukan server, tidak pernah dari query string
     * @return array<string, array<string, mixed>> section_key => data (selalu punya is_active)
     */
    public function sections(string $version = 'published'): array
    {
        $sections = [];
        $raw = $this->rawSections($version);

        foreach ($raw as $key => $section) {
            $sections[$key] = $this->extend($key, [
                ...$this->transform($section['content']),
                'is_active' => $section['is_active'],
            ]);
        }

        return $this->finish($sections, $raw);
    }

    /**
     * Konten mentah satu section untuk form admin: draft bila ada, di atas
     * konten bawaan. Placeholder dan data CTA/gambar tidak diubah.
     *
     * @return array<string, mixed>
     */
    public function editorContent(string $sectionKey): array
    {
        return $this->rawSections('preview')[$sectionKey]['content'] ?? [];
    }

    /**
     * Konten mentah versi published (fallback digabung), untuk editor admin.
     *
     * @return array<string, mixed>
     */
    public function publishedContent(string $sectionKey): array
    {
        return $this->rawSections('published')[$sectionKey]['content'] ?? [];
    }

    /**
     * URL gambar yang tampil di website untuk satu field gambar mentah:
     * media pilihan admin, atau gambar bawaan statis.
     *
     * @param array<string, mixed>|null $image
     */
    public static function imageUrl(?array $image): ?string
    {
        $media = ! empty($image['media_id']) ? Media::find($image['media_id']) : null;

        if ($media?->url()) {
            return $media->url();
        }

        $path = $image['path'] ?? null;

        return $path && is_file(public_path($path)) ? asset_v($path) : null;
    }

    /**
     * Tambahkan nilai terhitung (settings, angka) ke data satu section.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function extend(string $sectionKey, array $data): array
    {
        return $data;
    }

    /**
     * Penyesuaian yang membutuhkan lebih dari satu section sekaligus.
     *
     * @param array<string, array<string, mixed>> $sections
     * @param array<string, array{content: array<string, mixed>, is_active: bool}> $raw konten sebelum diubah
     * @return array<string, array<string, mixed>>
     */
    protected function finish(array $sections, array $raw): array
    {
        return $sections;
    }

    /** Rentang setoran harian satu kelas motor, mis. "Rp50.000 - Rp55.000". */
    protected function depositRange(string $kelas): string
    {
        return $this->text->plain("{setoran_{$kelas}_min} - {setoran_{$kelas}_max}");
    }

    protected function text(string $text): HtmlString
    {
        return new HtmlString($this->text->html($text));
    }

    /** @return array<string, array{content: array<string, mixed>, is_active: bool, section_name: ?string}> */
    private function rawSections(string $version): array
    {
        $fallbacks = config("content.{$this->slug()}", []);
        $keys = array_keys(config("cms.pages.{$this->slug()}.sections", []));

        return $this->content->getPageSectionsContent(
            $this->slug(),
            array_combine($keys, array_map(fn (string $key) => $fallbacks['sections'][$key] ?? [], $keys)),
            $version,
        );
    }

    /**
     * @param array<array-key, mixed> $values
     * @return array<array-key, mixed>
     */
    private function transform(array $values): array
    {
        $result = [];

        foreach ($values as $key => $value) {
            $result[$key] = match (true) {
                is_array($value) && array_key_exists('media_id', $value) => $this->image($value),
                is_array($value) && array_key_exists('type', $value) && array_key_exists('label', $value) => $this->cta($value),
                is_array($value) => $this->transform($value),
                is_string($value) && in_array($key, self::RAW_KEYS, true) => $value,
                is_string($value) => trim($value) === '' ? null : $this->text($value),
                default => $value,
            };
        }

        return $result;
    }

    /**
     * @param array<string, mixed> $cta
     * @return array<string, mixed>|null
     */
    protected function cta(array $cta): ?array
    {
        $resolved = $this->links->resolve($cta);

        return $resolved === null ? null : [...$resolved, 'label' => $this->text($resolved['label'])];
    }

    /**
     * Gambar pilihan admin (Media Library) menang atas path statis bawaan.
     *
     * @param array{media_id: ?int, alt?: ?string, path?: ?string} $image
     * @return array{src: string, srcset: ?string, alt: string, width: ?int, height: ?int}|null
     */
    private function image(array $image): ?array
    {
        $alt = trim((string) ($image['alt'] ?? ''));
        $media = $image['media_id'] ? Media::find($image['media_id']) : null;

        if ($media?->url()) {
            return [
                'src' => $media->url(),
                'srcset' => $this->mediaSrcset($media),
                'alt' => $alt !== '' ? $alt : (string) $media->alt_text,
                'width' => $media->width,
                'height' => $media->height,
            ];
        }

        $path = $image['path'] ?? null;

        if (! $path || ! is_file(public_path($path))) {
            return null;
        }

        [$width, $height] = getimagesize(public_path($path)) ?: [null, null];

        return ['src' => asset_v($path), 'srcset' => $this->srcset($path, $width), 'alt' => $alt, 'width' => $width, 'height' => $height];
    }

    /** srcset untuk media hasil `antaraya:import-media` yang membawa versi kecil. */
    private function mediaSrcset(Media $media): ?string
    {
        $variants = app(\App\Services\MediaService::class)->variantPaths($media->file_path);

        if ($variants === [] || ! $media->width) {
            return null;
        }

        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        $candidates = array_map(fn (int $width, string $path) => $disk->url($path)." {$width}w", array_keys($variants), $variants);

        return implode(', ', [...$candidates, $media->url()." {$media->width}w"]);
    }

    /** Versi kecil gambar statis dikenali dari nama file: "hub-armada-600.webp" mendampingi "hub-armada.webp". */
    private function srcset(string $path, ?int $width): ?string
    {
        ['dirname' => $directory, 'filename' => $name, 'extension' => $extension] = pathinfo($path);
        $candidates = [];

        foreach (glob(public_path("{$directory}/{$name}-*.{$extension}")) ?: [] as $file) {
            if (preg_match('/-(\d+)$/', pathinfo($file, PATHINFO_FILENAME), $match) && basename($file) === "{$name}-{$match[1]}.{$extension}") {
                $candidates[(int) $match[1]] = asset_v("{$directory}/".basename($file))." {$match[1]}w";
            }
        }

        if ($candidates === [] || ! $width) {
            return null;
        }

        ksort($candidates);

        return implode(', ', [...$candidates, asset_v($path)." {$width}w"]);
    }
}
