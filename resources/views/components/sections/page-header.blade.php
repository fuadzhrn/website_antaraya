{{-- Header halaman (semua halaman selain Beranda). Data: PageSectionRequest::pageHeaderRules(). --}}
@props(['data'])

@if ($data['is_active'])
    <section id="page-header" class="ca-section-sm ca-bg-alt">
        <div class="ca-container ca-page-header">
            <x-section-heading tag="h1" :eyebrow="$data['eyebrow'] ?? null" :title="$data['title']" :description="$data['subtitle'] ?? null" />

            @if ($data['image'] ?? null)
                <img class="ca-page-header__image" src="{{ $data['image']['src'] }}" alt="{{ $data['image']['alt'] }}" width="{{ $data['image']['width'] }}" height="{{ $data['image']['height'] }}">
            @endif
        </div>
    </section>
@endif
