<?php

namespace App\Http\Requests\Admin\Pages;

use App\Services\PartnershipCalculator;
use Illuminate\Validation\Rule;

class UpdateFleetSectionRequest extends PageSectionRequest
{
    protected function slug(): string
    {
        return 'fleet';
    }

    protected function sectionRules(): array
    {
        $label = ['required', 'string', 'max:60'];

        return match ($this->sectionKey()) {
            'page-header' => $this->pageHeaderRules(),
            'classes' => [
                ...$this->headingRules(),
                'example_label' => $label,
                'deposit_label' => $label,
                ...$this->repeaterRules('items', [
                    'class' => ['required', Rule::in(PartnershipCalculator::KELAS)],
                    'name' => $label,
                    'example' => ['nullable', 'string', 'max:80'],
                    'text' => ['required', 'string', 'max:300'],
                    ...$this->imageRules('image'),
                ]),
                'whatsapp_label' => $label,
                'whatsapp_message' => ['required', 'string', 'max:400'],
            ],
            'visual-disclaimer' => $this->disclaimerRules(),
            'why-electric-fleet' => [
                ...$this->headingRules(),
                ...$this->repeaterRules('items', [
                    'icon' => $this->iconRule(),
                    'title' => ['required', 'string', 'max:80'],
                    'text' => ['required', 'string', 'max:300'],
                ]),
                'note' => ['nullable', 'string', 'max:300'],
            ],
            'closing-cta' => $this->closingCtaRules(),
            default => [],
        };
    }
}
