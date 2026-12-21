<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates POST data shaped as settings[group][field] => value — the
 * whitelist of valid group/field pairs comes entirely from
 * config('site-settings.groups'); nothing outside it is ever validated
 * or persisted (see SettingsService::setMany()). Draft-workflow groups
 * (partnership) are not part of this form — see
 * UpdatePartnershipDraftRequest.
 */
class UpdateSiteSettingsRequest extends FormRequest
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
        $rules = [
            'settings' => ['array'],
        ];

        foreach ($this->directGroups() as $groupKey => $groupData) {
            foreach ($groupData['fields'] as $fieldKey => $fieldData) {
                $rules["settings.{$groupKey}.{$fieldKey}"] = $fieldData['rules'];
            }
        }

        return $rules;
    }

    /**
     * Label admin sebagai nama field di pesan error ("Email harus …",
     * bukan "settings.contact.email harus …").
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $attributes = [];

        foreach ($this->directGroups() as $groupKey => $groupData) {
            foreach ($groupData['fields'] as $fieldKey => $fieldData) {
                $attributes["settings.{$groupKey}.{$fieldKey}"] = $fieldData['label'];
            }
        }

        return $attributes;
    }

    /**
     * Normalize submitted values before validation: trim strings, lowercase
     * emails, and turn empty strings into null so "cleared" fields save as
     * null rather than an empty string.
     */
    protected function prepareForValidation(): void
    {
        $settings = $this->input('settings', []);

        if (! is_array($settings)) {
            return;
        }

        foreach ($this->directGroups() as $groupKey => $groupData) {
            foreach ($groupData['fields'] as $fieldKey => $fieldData) {
                if (! array_key_exists($fieldKey, $settings[$groupKey] ?? [])) {
                    continue;
                }

                $value = $settings[$groupKey][$fieldKey];

                if (is_string($value)) {
                    $value = trim($value);
                    $value = $value === '' ? null : $value;
                }

                if ($value !== null && $fieldData['type'] === 'email') {
                    $value = strtolower($value);
                }

                if ($value !== null && $fieldData['type'] === 'media') {
                    $value = is_numeric($value) ? (int) $value : null;
                }

                $settings[$groupKey][$fieldKey] = $value;
            }
        }

        $this->merge(['settings' => $settings]);
    }

    /** @return array<string, array<string, mixed>> grup yang langsung tersimpan (tanpa draft) */
    private function directGroups(): array
    {
        return array_filter(
            config('site-settings.groups'),
            fn (array $group) => ($group['workflow'] ?? null) !== 'draft',
        );
    }
}
