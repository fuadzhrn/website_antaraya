<?php

namespace App\Console\Commands;

use App\Models\Media;
use App\Models\PageSection;
use App\Services\ActivityLogService;
use App\Services\ContentService;
use App\Services\MediaService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Masukkan gambar statis yang dipakai konten bawaan (config/content) ke Media
 * Library, lalu isi field gambar section yang masih kosong dengan ID media
 * tersebut (versi published maupun draft). Idempoten: aman dijalankan ulang.
 *
 * Gambar yang dipilih admin (media_id terisi) tidak pernah ditimpa.
 */
class ImportMediaCommand extends Command
{
    private const FOLDERS = '#^assets/images/(fleet|home|about)/[a-z0-9-]+\.(webp|png|jpe?g)$#';

    protected $signature = 'antaraya:import-media';

    protected $description = 'Masukkan gambar bawaan konten ke Media Library dan pakai di section yang gambarnya masih kosong';

    public function handle(MediaService $mediaService, ContentService $content, ActivityLogService $activityLog): int
    {
        $images = $this->fallbackImages();

        if ($images === []) {
            $this->warn('Tidak ada gambar bawaan untuk diimpor.');

            return self::SUCCESS;
        }

        /** @var array<string, Media> $media */
        $media = [];
        $created = 0;

        foreach ($images as $path => $alt) {
            [$media[$path], $isNew] = $mediaService->importStatic($path, $alt);
            $created += (int) $isNew;
        }

        $updated = DB::transaction(fn () => $this->fillSections($media, $content));

        $this->info("Media baru: {$created}, sudah ada: ".(count($images) - $created).". Section diperbarui: {$updated}.");

        if ($created > 0 || $updated > 0) {
            $activityLog->record('media.imported');
        }

        return self::SUCCESS;
    }

    /** @return array<string, string> path => alt (alt dari kemunculan pertama di konten) */
    private function fallbackImages(): array
    {
        $images = [];

        foreach (array_keys(config('cms.pages', [])) as $slug) {
            $this->eachImage(config("content.{$slug}.sections", []), function (array $image) use (&$images) {
                $path = (string) ($image['path'] ?? '');

                if (preg_match(self::FOLDERS, $path) && is_file(public_path($path)) && ! isset($images[$path])) {
                    $images[$path] = trim((string) ($image['alt'] ?? '')) ?: pathinfo($path, PATHINFO_FILENAME);
                }
            });
        }

        return $images;
    }

    /** @param array<string, Media> $media */
    private function fillSections(array $media, ContentService $content): int
    {
        $updated = 0;

        foreach (PageSection::with('page')->get() as $section) {
            $fallback = config("content.{$section->page?->slug}.sections.{$section->section_key}", []);
            $changed = false;

            $patch = $this->patch($content->mergeContent($fallback, $section->content ?? []), $media);
            if ($patch !== null) {
                $section->content = $content->mergeContent($section->content ?? [], $patch);
                $changed = true;
            }

            if ($section->draft_content !== null) {
                $draftPatch = $this->patch($content->mergeContent($fallback, $section->draft_content), $media);
                if ($draftPatch !== null) {
                    $section->draft_content = $content->mergeContent($section->draft_content, $draftPatch);
                    $changed = true;
                }
            }

            if ($changed) {
                $section->save();
                $updated++;
            }
        }

        return $updated;
    }

    /**
     * Bagian konten yang perlu diubah: gambar kosong yang path-nya diimpor.
     * Daftar (repeater) dikembalikan utuh karena ContentService mengganti
     * daftar secara keseluruhan saat menggabungkan.
     *
     * @param array<array-key, mixed> $values
     * @param array<string, Media> $media
     * @return array<array-key, mixed>|null
     */
    private function patch(array $values, array $media): ?array
    {
        if ($this->isImage($values)) {
            $path = (string) ($values['path'] ?? '');

            return empty($values['media_id']) && isset($media[$path]) ? [...$values, 'media_id' => $media[$path]->id] : null;
        }

        $patch = [];

        foreach ($values as $key => $value) {
            if (! is_array($value)) {
                continue;
            }

            if (array_is_list($value) && ! $this->isImage($value)) {
                $changed = false;
                $items = array_map(function ($item) use ($media, &$changed) {
                    $itemPatch = is_array($item) ? $this->patch($item, $media) : null;
                    if ($itemPatch === null) {
                        return $item;
                    }
                    $changed = true;

                    return $this->isImage($item) ? $itemPatch : app(ContentService::class)->mergeContent($item, $itemPatch);
                }, $value);

                if ($changed) {
                    $patch[$key] = $items;
                }

                continue;
            }

            if (($child = $this->patch($value, $media)) !== null) {
                $patch[$key] = $child;
            }
        }

        return $patch === [] ? null : $patch;
    }

    /** @param array<array-key, mixed> $value */
    private function isImage(array $value): bool
    {
        return array_key_exists('media_id', $value);
    }

    /**
     * Panggil $callback untuk setiap array gambar ({media_id, alt, path}).
     *
     * @param array<array-key, mixed> $values
     */
    private function eachImage(array $values, callable $callback): void
    {
        if ($this->isImage($values)) {
            $callback($values);

            return;
        }

        foreach ($values as $value) {
            if (is_array($value)) {
                $this->eachImage($value, $callback);
            }
        }
    }
}
