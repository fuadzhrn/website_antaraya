<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

/**
 * Aturan validasi file Media Library (config/media.php): gambar, atau
 * dokumen PDF. Jenisnya ditentukan dari isi file, bukan ekstensinya.
 */
class MediaUploadRules
{
    /** @return array<int, string> */
    public static function forUpload(?UploadedFile $file): array
    {
        return in_array($file?->getMimeType(), config('media.document.mime_types'), true) ? self::document() : self::image();
    }

    /** @return array<int, string> */
    public static function image(): array
    {
        return [
            'required',
            'file',
            'image',
            'mimes:'.implode(',', config('media.allowed_mimes')),
            'mimetypes:'.implode(',', config('media.allowed_mime_types')),
            'max:'.config('media.max_size_kb'),
            'dimensions:max_width='.config('media.max_width').',max_height='.config('media.max_height'),
        ];
    }

    /** @return array<int, string> */
    public static function document(): array
    {
        return [
            'required',
            'file',
            'extensions:'.implode(',', config('media.document.mimes')),
            'mimetypes:'.implode(',', config('media.document.mime_types')),
            'max:'.config('media.document.max_size_kb'),
        ];
    }
}
