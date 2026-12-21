{{--
    Gambar kartu dalam area bertinggi tetap (object-fit: contain). Lebar
    tampil dibatasi setengah lebar file agar tetap tajam di layar retina.
    $image: {src, alt, width, height} dari PagePresenter.
--}}
@props(['image'])

<div {{ $attributes->class(['ca-fitted-image']) }}>
    <img src="{{ $image['src'] }}" alt="{{ $image['alt'] }}" width="{{ $image['width'] }}" height="{{ $image['height'] }}" loading="lazy" @if ($image['width']) style="max-width: {{ intdiv($image['width'], 2) }}px" @endif>
</div>
