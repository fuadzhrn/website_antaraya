{{--
    Satu pertanyaan accordion, dipakai di dalam elemen [data-accordion].
    Terbuka sejak dari server (tetap terbaca tanpa JavaScript);
    faq-accordion.js yang menutup dan membukanya.
--}}
@props(['id', 'question'])

<div {{ $attributes->class(['ca-faq-item']) }}>
    <h3 class="ca-faq-item__heading">
        <button type="button" class="ca-faq-item__question" data-accordion-trigger aria-expanded="true" aria-controls="{{ $id }}">
            <span>{{ $question }}</span>
            <x-icon name="chevron-right" size="24" class="ca-faq-item__icon" />
        </button>
    </h3>
    <div id="{{ $id }}" class="ca-faq-item__answer ca-faq-text">{{ $slot }}</div>
</div>
