<?php

namespace App\Presenters\Pages;

use App\Services\SettingsService;
use App\Support\LongText;

class PrivacyPresenter extends PagePresenter
{
    /**
     * Key settings ID analytics. Belum ada sampai Tahap 5 (tracking); begitu
     * salah satunya terisi, bagian analytics di halaman ini ikut tampil.
     */
    public const ANALYTICS_KEYS = ['analytics.ga4_measurement_id', 'analytics.meta_pixel_id'];

    public function slug(): string
    {
        return 'privacy';
    }

    protected function extend(string $sectionKey, array $data): array
    {
        $settings = app(SettingsService::class);
        $hasAnalytics = array_filter(array_map(fn (string $key) => $settings->get($key), self::ANALYTICS_KEYS)) !== [];

        // Satu dokumen, supaya daftar isi memuat semua bagian yang tampil.
        $markdown = implode("\n\n", array_filter([
            $data['body'] ?? null,
            $hasAnalytics ? ($data['analytics_body'] ?? null) : null,
            $data['contact_body'] ?? null,
        ]));

        return [
            ...$data,
            ...LongText::render($this->text->plain($markdown)),
            'contacts' => array_filter([
                'Perusahaan' => $settings->get('footer.company'),
                'Alamat' => $settings->get('contact.address'),
                'Email' => $settings->get('contact.email'),
                'WhatsApp' => $settings->get('contact.whatsapp'),
            ]),
        ];
    }
}
