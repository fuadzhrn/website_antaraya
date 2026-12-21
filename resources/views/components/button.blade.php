{{--
    Tombol publik — varian sesuai CLAUDE.md bagian 4:
    primary | secondary | secondary-on-dark | link.
    Ikon (opsional) memakai <x-icon> (Lucide, inline SVG 20px).
--}}
@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
    'icon' => null,
    'iconPosition' => 'left',
    'target' => null,
])

@php
    $allowedVariants = ['primary', 'secondary', 'secondary-on-dark', 'link'];
    $allowedSizes = ['sm', 'md', 'lg'];

    $variant = in_array($variant, $allowedVariants, true) ? $variant : 'primary';
    $size = in_array($size, $allowedSizes, true) ? $size : 'md';

    $classes = 'ca-btn ca-btn--' . $variant . ' ca-btn--' . $size;
@endphp

@if ($href)
    <a
        href="{{ $href }}"
        @if ($target) target="{{ $target }}" @if ($target === '_blank') rel="noopener noreferrer" @endif @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
        @if ($icon && $iconPosition === 'left')
            <x-icon :name="$icon" class="ca-btn__icon" />
        @endif

        <span class="ca-btn__label">{{ $slot }}</span>

        @if ($icon && $iconPosition === 'right')
            <x-icon :name="$icon" class="ca-btn__icon" />
        @endif
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->merge(['class' => $classes]) }}
    >
        @if ($icon && $iconPosition === 'left')
            <x-icon :name="$icon" class="ca-btn__icon" />
        @endif

        <span class="ca-btn__label">{{ $slot }}</span>

        @if ($icon && $iconPosition === 'right')
            <x-icon :name="$icon" class="ca-btn__icon" />
        @endif
    </button>
@endif
