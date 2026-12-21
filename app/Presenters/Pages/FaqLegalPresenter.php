<?php

namespace App\Presenters\Pages;

use App\Models\Media;

class FaqLegalPresenter extends PagePresenter
{
    public function slug(): string
    {
        return 'faq-legal';
    }

    protected function extend(string $sectionKey, array $data): array
    {
        if ($sectionKey !== 'legal-documents') {
            return $data;
        }

        return [
            ...$data,
            // Tanpa dokumen, section tidak pernah tampil kosong.
            'is_active' => $data['is_active'] && $data['items'] !== [],
            'items' => array_map(fn (array $item) => [...$item, 'file' => $this->file($item['file_media_id'] ?? null)], $data['items']),
        ];
    }

    /** @return array{url: string, info: string}|null */
    private function file(int|string|null $mediaId): ?array
    {
        $media = $mediaId ? Media::find($mediaId) : null;
        $url = $media?->url();

        return $url === null ? null : [
            'url' => $url,
            'info' => strtoupper(pathinfo($media->file_name, PATHINFO_EXTENSION)).', '.$media->formattedFileSize(),
        ];
    }
}
