<?php

namespace App\View\Components;

use App\Support\InlineSvg;
use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * <x-brand-icon name="whatsapp" size="20|24" class="..." label="..." />
 *
 * Logo merek dari Simple Icons (CC0) di public/assets/icons/brands/{name}.svg,
 * disisipkan inline dengan fill="currentColor". Dekoratif (aria-hidden)
 * kecuali diberi `label`.
 * Nama yang tidak ada: exception saat APP_DEBUG=true, kosong di production.
 */
class BrandIcon extends Component
{
    public int $pixelSize;

    /** @var array{viewBox: string, inner: string}|null */
    public ?array $svg;

    public function __construct(
        public string $name,
        int|string $size = 20,
        public ?string $label = null,
    ) {
        $this->pixelSize = in_array((int) $size, Icon::SIZES, true) ? (int) $size : Icon::SIZES[0];
        $this->svg = InlineSvg::get(InlineSvg::SET_BRANDS, $name);
    }

    public function render(): View
    {
        return view('components.brand-icon');
    }
}
