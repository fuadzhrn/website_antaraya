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
        $chips = [];

        // Pesan WhatsApp dari teks mentah: nama di $sections sudah di-escape HTML.
        foreach ($content['items'] as $index => $item) {
            $id = "kelas-{$item['class']}";
            $isFirst = ! isset($chips[$id]);

            $sections['classes']['items'][$index] = [
                ...$sections['classes']['items'][$index],
                // Kelas yang sama bisa muncul dua kali (contoh merek lain); anchor ke yang pertama.
                'id' => $isFirst ? $id : "{$id}-{$index}",
                'badge' => strtoupper($item['class']),
                'deposit' => $this->depositRange($item['class']),
                'message' => str_replace('[kelas]', $this->text->plain($item['name']), $this->text->plain($template)),
            ];

            $chips[$id] ??= strtoupper($item['class']);
        }

        $sections['page-header']['chips'] = $sections['classes']['is_active'] ? $chips : [];

        return $sections;
    }
}
