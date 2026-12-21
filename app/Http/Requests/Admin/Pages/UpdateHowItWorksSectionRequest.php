<?php

namespace App\Http\Requests\Admin\Pages;

class UpdateHowItWorksSectionRequest extends PageSectionRequest
{
    protected function slug(): string
    {
        return 'how-it-works';
    }

    protected function sectionRules(): array
    {
        $title = ['required', 'string', 'max:80'];
        $text = ['required', 'string', 'max:300'];

        return match ($this->sectionKey()) {
            'page-header' => $this->pageHeaderRules(),
            'partnership-steps' => [
                ...$this->headingRules(),
                ...$this->repeaterRules('items', ['title' => $title, 'text' => $text]),
            ],
            'service-coverage' => [
                ...$this->headingRules(),
                ...$this->repeaterRules('items', ['title' => $title, 'text' => $text, ...$this->imageRules('image')]),
                'transparency_title' => $title,
                'transparency_text' => $text,
            ],
            'closing-cta' => $this->closingCtaRules(),
            default => [],
        };
    }
}
