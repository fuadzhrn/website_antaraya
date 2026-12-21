<?php

namespace App\Services;

use App\Support\WhatsAppNumber;
use InvalidArgumentException;

/**
 * Satu-satunya pembuat link WhatsApp (CLAUDE.md 5A "CTA WhatsApp"). Nomor
 * dari settings contact.whatsapp; pesan bawaan per audiens dari grup
 * settings `whatsapp`. Pesan boleh memakai placeholder variabel kemitraan.
 */
class WhatsAppLinkService
{
    public const AUDIENCES = ['mitra', 'driver', 'umum'];

    public const MESSAGE_MAX_LENGTH = 500;

    public function __construct(
        private readonly SettingsService $settings,
        private readonly PartnershipTextService $text,
    ) {
    }

    /**
     * @return string|null null bila nomor belum diisi atau tidak valid
     *
     * @throws InvalidArgumentException bila audiens tidak dikenal
     */
    public function url(string $audience, ?string $message = null): ?string
    {
        if (! in_array($audience, self::AUDIENCES, true)) {
            throw new InvalidArgumentException(sprintf(
                'Audiens WhatsApp "%s" tidak dikenal. Pilihan: %s.',
                $audience,
                implode(', ', self::AUDIENCES),
            ));
        }

        $number = WhatsAppNumber::normalize($this->settings->get('contact.whatsapp'));

        if ($number === null) {
            return null;
        }

        return 'https://wa.me/'.$number.'?text='.rawurlencode($this->message($audience, $message));
    }

    /** Pesan akhir (teks polos, placeholder sudah diganti). */
    public function message(string $audience, ?string $message = null): string
    {
        $message = trim((string) $message);

        if ($message === '') {
            $message = (string) $this->settings->get(
                "whatsapp.message_{$audience}",
                config("site-settings.groups.whatsapp.fields.message_{$audience}.default"),
            );
        }

        return $this->text->plain($message);
    }
}
