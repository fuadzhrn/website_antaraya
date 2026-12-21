<?php

namespace App\Http\Requests\Admin\Pages;

class UpdateHomeSectionRequest extends PageSectionRequest
{
    protected function slug(): string
    {
        return 'home';
    }

    protected function sectionRules(): array
    {
        $label = ['required', 'string', 'max:60'];
        $logo = ['name' => ['required', 'string', 'max:60'], ...$this->imageRules('logo')];

        return match ($this->sectionKey()) {
            'hero' => [
                ...$this->headingRules(),
                'eyebrow_mobile' => ['nullable', 'string', 'max:60'],
                'title_highlight' => ['nullable', 'string', 'max:60'],
                'subtitle_mobile' => ['nullable', 'string', 'max:200'],
                ...$this->ctaRules('primary_cta'),
                ...$this->ctaRules('secondary_cta'),
                ...$this->imageRules('image_left'),
                ...$this->imageRules('image_center'),
                ...$this->imageRules('image_right'),
                'note' => ['nullable', 'string', 'max:160'],
            ],
            'key-figures' => [
                'title' => ['required', 'string', 'max:160'],
                'quota_label' => $label,
                'down_payment_label' => $label,
                'share_label' => $label,
                'driver_value' => ['required', 'string', 'max:20'],
                'driver_label' => $label,
            ],
            'advantages' => [
                ...$this->headingRules(),
                ...$this->repeaterRules('items', [
                    'icon' => $this->iconRule(),
                    'title' => ['required', 'string', 'max:80'],
                    'text' => ['required', 'string', 'max:300'],
                ]),
            ],
            'why-electric' => [
                ...$this->headingRules(),
                ...$this->imageRules('image'),
                'petrol_label' => $label,
                'electric_label' => $label,
                ...$this->repeaterRules('rows', [
                    'aspect' => $label,
                    'petrol' => ['required', 'string', 'max:200'],
                    'electric' => ['required', 'string', 'max:200'],
                ]),
                'note' => ['nullable', 'string', 'max:300'],
            ],
            'partnership-summary' => [
                ...$this->headingRules(),
                ...$this->imageRules('image'),
                'fee_label' => $label,
                'down_payment_label' => $label,
                'term_label' => $label,
                'quota_label' => $label,
                ...$this->ctaRules('cta'),
            ],
            'ecosystem' => [
                ...$this->headingRules(),
                'apps_label' => $label,
                ...$this->repeaterRules('apps', $logo),
                'brands_label' => $label,
                ...$this->repeaterRules('brands', $logo),
            ],
            'closing-cta' => $this->closingCtaRules(),
            default => [],
        };
    }
}
