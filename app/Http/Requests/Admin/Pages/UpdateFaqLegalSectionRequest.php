<?php

namespace App\Http\Requests\Admin\Pages;

class UpdateFaqLegalSectionRequest extends PageSectionRequest
{
    protected function slug(): string
    {
        return 'faq-legal';
    }

    protected function sectionRules(): array
    {
        return match ($this->sectionKey()) {
            'page-header' => $this->pageHeaderRules(),
            'faq' => [
                ...$this->headingRules(),
                ...$this->repeaterRules('items', [
                    'question' => ['required', 'string', 'max:250'],
                    'answer' => ['required', 'string', 'max:2000'],
                ]),
            ],
            'legal-documents' => [
                ...$this->headingRules(),
                'file_label' => ['required', 'string', 'max:60'],
                ...$this->repeaterRules('items', [
                    'name' => ['required', 'string', 'max:120'],
                    'number' => ['nullable', 'string', 'max:120'],
                    'note' => ['nullable', 'string', 'max:300'],
                    'file_media_id' => ['nullable', 'integer', 'exists:media,id'],
                ]),
            ],
            'general-disclaimer' => $this->disclaimerRules(),
            default => [],
        };
    }
}
