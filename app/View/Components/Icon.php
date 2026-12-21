<?php

namespace App\View\Components;

use App\Support\InlineSvg;
use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * <x-icon name="truck" size="20|24" class="..." label="..." />
 *
 * Ikon Lucide dari public/assets/icons/lucide/{name}.svg, disisipkan inline
 * (tanpa JavaScript). stroke-width 1,75; ukuran 20px (inline) atau 24px
 * (chip). Dekoratif (aria-hidden) kecuali diberi `label`.
 * Nama yang tidak ada: exception saat APP_DEBUG=true, kosong di production.
 */
class Icon extends Component
{
    public const SIZES = [20, 24];

    public int $pixelSize;

    /** @var array{viewBox: string, inner: string}|null */
    public ?array $svg;

    public function __construct(
        public string $name,
        int|string $size = 20,
        public ?string $label = null,
    ) {
        $this->pixelSize = in_array((int) $size, self::SIZES, true) ? (int) $size : self::SIZES[0];
        $this->svg = InlineSvg::get(InlineSvg::SET_LUCIDE, $name);
    }

    public function render(): View
    {
        return view('components.icon');
    }
}
