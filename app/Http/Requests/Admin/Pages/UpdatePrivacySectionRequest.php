<?php

namespace App\Http\Requests\Admin\Pages;

class UpdatePrivacySectionRequest extends PageSectionRequest
{
    protected function slug(): string
    {
        return 'privacy';
    }

    protected function sectionRules(): array
    {
        return $this->sectionKey() === 'content' ? [
            ...$this->longTextRules(),
            'draft_note' => ['nullable', 'string', 'max:300'],
            'analytics_body' => ['nullable', 'string', 'max:5000'],
            'contact_body' => ['nullable', 'string', 'max:2000'],
        ] : [];
    }
}
