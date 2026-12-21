{{--
    Kartu ikon: chip 52px (radius 12px, ikon 24px) + judul + deskripsi.
    variant: advantage (orange-50 / ikon orange-700) | info (navy-50 / ikon navy-900)
--}}
@props([
    'icon' => 'circle',
    'title',
    'description' => null,
    'variant' => 'advantage',
    'tag' => 'h3',
])

@php
    $allowedVariants = ['advantage', 'info'];
    $variant = in_array($variant, $allowedVariants, true) ? $variant : 'advantage';
    $tag = in_array($tag, ['h2', 'h3', 'h4'], true) ? $tag : 'h3';
@endphp

<div {{ $attributes->merge(['class' => 'ca-icon-box ca-icon-box--' . $variant]) }}>
    <span class="ca-icon-chip ca-icon-chip--{{ $variant }}">
        <x-icon :name="$icon" size="24" />
    </span>

    <div class="ca-icon-box__content">
        <{{ $tag }} class="ca-icon-box__title ca-card-title">{{ $title }}</{{ $tag }}>

        @if ($description)
            <p class="ca-icon-box__description ca-body-sm">{{ $description }}</p>
        @endif
    </div>
</div>
