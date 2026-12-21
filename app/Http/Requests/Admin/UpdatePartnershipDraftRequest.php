<?php

namespace App\Http\Requests\Admin;

use App\Services\PartnershipSettingsService;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi form draft grup `partnership` (partnership[key] => nilai).
 * Aturan dan validasi silang ada di PartnershipSettingsService::validator(),
 * dipakai juga saat publish.
 */
class UpdatePartnershipDraftRequest extends FormRequest
{
    protected $errorBag = 'partnership';

    public function authorize(): bool
    {
        return true;
    }

    public function validator(PartnershipSettingsService $partnership): Validator
    {
        return $partnership->validator($this->values($partnership));
    }

    protected function getRedirectUrl(): string
    {
        return route('admin.settings.index').'#partnership';
    }

    /**
     * Hanya key yang dikenal; teks kosong menjadi null.
     *
     * @return array<string, mixed>
     */
    private function values(PartnershipSettingsService $partnership): array
    {
        $input = $this->input('partnership');
        $values = [];

        foreach (array_keys($partnership->fields()) as $key) {
            $value = is_array($input) ? ($input[$key] ?? null) : null;
            $value = is_string($value) ? trim($value) : $value;
            $values[$key] = $value === '' ? null : $value;
        }

        return $values;
    }
}
