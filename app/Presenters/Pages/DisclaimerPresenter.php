<?php

namespace App\Presenters\Pages;

use App\Support\LongText;

class DisclaimerPresenter extends PagePresenter
{
    public function slug(): string
    {
        return 'disclaimer';
    }

    protected function extend(string $sectionKey, array $data): array
    {
        return [...$data, ...LongText::render($this->text->plain((string) ($data['body'] ?? '')))];
    }
}
