<?php

namespace App\Http\Requests\Admin\Media;

use App\Support\MediaUploadRules;
use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $file = $this->file('file');

        return [
            'file' => MediaUploadRules::forUpload(is_array($file) ? null : $file),
            'alt_text' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
