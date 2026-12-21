<?php

namespace App\Http\Requests\Admin\Pages;

class UpdateAboutSectionRequest extends PageSectionRequest
{
    protected function slug(): string
    {
        return 'about';
    }

    protected function sectionRules(): array
    {
        $title = ['required', 'string', 'max:80'];
        $text = ['required', 'string', 'max:300'];
        $card = ['icon' => $this->iconRule(), 'title' => $title, 'text' => $text];

        return match ($this->sectionKey()) {
            'page-header' => $this->pageHeaderRules(),
            'program-profile' => [
                'eyebrow' => ['nullable', 'string', 'max:80'],
                'title' => ['required', 'string', 'max:160'],
                'text' => ['required', 'string', 'max:1500'],
                'value_title' => $title,
                'mitra_title' => $title,
                'mitra_text' => $text,
                'driver_title' => $title,
                'driver_text' => $text,
            ],
            'ecosystem-roles' => [...$this->headingRules(), ...$this->repeaterRules('items', $card)],
            'vision-pillars' => [
                'eyebrow' => ['nullable', 'string', 'max:80'],
                'title' => ['required', 'string', 'max:160'],
                'vision' => ['required', 'string', 'max:500'],
                ...$this->repeaterRules('items', $card),
            ],
            'closing-cta' => $this->closingCtaRules(),
            default => [],
        };
    }
}
