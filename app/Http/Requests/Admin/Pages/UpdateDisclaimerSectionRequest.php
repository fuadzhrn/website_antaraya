<?php

namespace App\Http\Requests\Admin\Pages;

class UpdateDisclaimerSectionRequest extends PageSectionRequest
{
    protected function slug(): string
    {
        return 'disclaimer';
    }

    protected function sectionRules(): array
    {
        return $this->sectionKey() === 'content' ? $this->longTextRules() : [];
    }
}
