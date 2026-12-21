{{-- Lihat App\View\Components\Icon. Isi SVG berasal dari file lokal tepercaya (lucide-static). --}}
@if ($svg)
<svg xmlns="http://www.w3.org/2000/svg" viewBox="{{ $svg['viewBox'] }}" width="{{ $pixelSize }}" height="{{ $pixelSize }}" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" focusable="false" @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif {{ $attributes->class(['ca-icon']) }}>{!! $svg['inner'] !!}</svg>
@endif
