<?php

namespace App\Http\Requests\Admin\Pages;

use App\Services\PartnershipCalculator;
use Illuminate\Validation\Rule;

class UpdateSchemesSectionRequest extends PageSectionRequest
{
    protected function slug(): string
    {
        return 'schemes';
    }

    protected function sectionRules(): array
    {
        $label = ['required', 'string', 'max:80'];
        $text = ['required', 'string', 'max:600'];

        return match ($this->sectionKey()) {
            'page-header' => $this->pageHeaderRules(),
            'partnership-structure' => [
                ...$this->headingRules(),
                'fee_label' => $label,
                'down_payment_label' => $label,
                'quota_label' => $label,
                'term_label' => $label,
                'battery_title' => $label,
                'battery_text' => $text,
                'distribution_title' => $label,
                'provider_label' => $label,
                'antaraya_label' => $label,
                'mitra_label' => $label,
            ],
            'calculator' => [
                ...$this->headingRules(),
                'days_note' => ['nullable', 'string', 'max:160'],
                'disclaimer' => $text,
                'whatsapp_label' => ['required', 'string', 'max:60'],
                'whatsapp_message' => ['required', 'string', 'max:400'],
            ],
            'driver-earnings' => [
                ...$this->headingRules(),
                'class_label' => $label,
                'deposit_label' => $label,
                'gross_label' => $label,
                'net_label' => $label,
                ...$this->repeaterRules('rows', [
                    'class' => ['required', Rule::in(PartnershipCalculator::KELAS)],
                    'gross' => ['required', 'string', 'max:60'],
                    'net' => ['required', 'string', 'max:60'],
                ]),
                'note' => ['required', 'string', 'max:300'],
            ],
            'disclaimer' => $this->disclaimerRules(),
            'battery-bi-checking' => [
                ...$this->headingRules(),
                'battery_title' => $label,
                'battery_text' => $text,
                'bi_title' => $label,
                'bi_text' => $text,
                'fee_label' => $label,
                'fee_empty_text' => $label,
            ],
            'closing-cta' => $this->closingCtaRules(),
            default => [],
        };
    }
}
