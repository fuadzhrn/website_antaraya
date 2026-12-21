<?php

namespace App\Presenters\Pages;

class HowItWorksPresenter extends PagePresenter
{
    public function slug(): string
    {
        return 'how-it-works';
    }

    protected function finish(array $sections, array $raw): array
    {
        // Angka besar di header = jumlah langkah di partnership-steps.
        $sections['page-header']['step_count'] = count($sections['partnership-steps']['items']);

        return $sections;
    }
}
