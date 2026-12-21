<?php

namespace App\Presenters\Pages;

class FleetPresenter extends PagePresenter
{
    public function slug(): string
    {
        return 'fleet';
    }

    protected function finish(array $sections, array $raw): array
    {
        $content = $raw['classes']['content'];
        $template = (string) ($content['whatsapp_message'] ?? '');

        // Pesan WhatsApp dari teks mentah: nama di $sections sudah di-escape HTML.
        foreach ($content['items'] as $index => $item) {
            $sections['classes']['items'][$index] = [
                ...$sections['classes']['items'][$index],
                'badge' => strtoupper($item['class']),
                'deposit' => $this->depositRange($item['class']),
                'message' => str_replace('[kelas]', $this->text->plain($item['name']), $this->text->plain($template)),
            ];
        }

        return $sections;
    }
}
