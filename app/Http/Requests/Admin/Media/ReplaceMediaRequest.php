<?php

namespace App\Http\Requests\Admin\Media;

use App\Support\MediaUploadRules;
use Illuminate\Foundation\Http\FormRequest;

class ReplaceMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * File pengganti harus sejenis: gambar yang sedang dipakai di website
     * tidak boleh berubah menjadi PDF, dan sebaliknya.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'file' => $this->route('media')->isImage() ? MediaUploadRules::image() : MediaUploadRules::document(),
        ];
    }
}
