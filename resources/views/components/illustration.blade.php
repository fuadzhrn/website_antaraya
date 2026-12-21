{{--
    Foto dengan sudut membulat. Lebar tampil dibatasi setengah lebar file agar
    tetap tajam di layar retina. $image: {src, srcset, alt, width, height}
    dari PagePresenter. eager: hanya untuk gambar di layar pertama.
--}}
@props(['image', 'sizes' => '100vw', 'eager' => false])

<figure {{ $attributes->class(['ca-illustration']) }} @if ($image['width']) style="max-width: {{ intdiv($image['width'], 2) }}px" @endif>
    <img
        src="{{ $image['src'] }}"
        @if ($image['srcset'] ?? null) srcset="{{ $image['srcset'] }}" sizes="{{ $sizes }}" @endif
        alt="{{ $image['alt'] }}"
        width="{{ $image['width'] }}"
        height="{{ $image['height'] }}"
        @if ($eager) fetchpriority="high" @else loading="lazy" @endif
    >
</figure>
