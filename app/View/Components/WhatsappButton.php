<?php

namespace App\View\Components;

use App\Services\WhatsAppLinkService;
use Illuminate\View\Component;
use Illuminate\View\View;
use InvalidArgumentException;

/**
 * <x-whatsapp-button audience="mitra|driver|umum" source="{slug}.{section-key}"
 *     variant="primary|secondary|secondary-on-dark" :message="null">Label</x-whatsapp-button>
 *
 * `source` menjadi data-wa-source untuk tracking (Tahap 5). Varian tambahan
 * "floating" khusus tombol melayang: hanya ikon, label dibaca screen reader.
 * Bila nomor WhatsApp belum diisi: tidak merender apa pun, kecuali
 * peringatan di environment local.
 */
class WhatsappButton extends Component
{
    public const VARIANTS = ['primary', 'secondary', 'secondary-on-dark', 'floating'];

    public ?string $url;

    public bool $showMissingNumberWarning;

    public function __construct(
        WhatsAppLinkService $links,
        public string $audience,
        public string $source,
        public string $variant = 'primary',
        public string $size = 'md',
        ?string $message = null,
    ) {
        if (! in_array($variant, self::VARIANTS, true)) {
            throw new InvalidArgumentException("Varian tombol WhatsApp \"{$variant}\" tidak dikenal.");
        }

        $this->url = $links->url($audience, $message);
        $this->showMissingNumberWarning = $this->url === null && app()->environment('local');
    }

    public function render(): View
    {
        return view('components.whatsapp-button');
    }
}
