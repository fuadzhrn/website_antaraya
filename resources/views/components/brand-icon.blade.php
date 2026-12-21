{{-- Lihat App\View\Components\BrandIcon. Isi SVG berasal dari file lokal tepercaya (simple-icons, CC0). --}}
@if ($svg)
<svg xmlns="http://www.w3.org/2000/svg" viewBox="{{ $svg['viewBox'] }}" width="{{ $pixelSize }}" height="{{ $pixelSize }}" fill="currentColor" focusable="false" @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif {{ $attributes->class(['ca-icon', 'ca-icon--brand']) }}>{!! $svg['inner'] !!}</svg>
@endif
