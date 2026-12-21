{{--
    Gambar kartu dalam area bertinggi tetap (object-fit: contain), dengan
    keterangan "Ilustrasi". Lebar tampil dibatasi setengah lebar file agar
    tetap tajam di layar retina.
    $image: {src, srcset, alt, width, height} dari PagePresenter.
--}}
@props(['image', 'sizes' => '(min-width: 1024px) 600px, 85vw'])

<figure {{ $attributes->class(['ca-fitted-image']) }}>
    <img
        src="{{ $image['src'] }}"
        @if ($image['srcset'] ?? null) srcset="{{ $image['srcset'] }}" sizes="{{ $sizes }}" @endif
        alt="{{ $image['alt'] }}"
        width="{{ $image['width'] }}"
        height="{{ $image['height'] }}"
        loading="lazy"
        @if ($image['width']) style="max-width: {{ intdiv($image['width'], 2) }}px" @endif
    >
    <figcaption class="ca-illustration-tag">Ilustrasi</figcaption>
</figure>
