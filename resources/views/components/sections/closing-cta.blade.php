{{-- CTA penutup (semua halaman). $page = slug, untuk data-wa-source. --}}
@props(['data', 'page'])

@if ($data['is_active'])
    <section id="closing-cta" class="ca-section-sm ca-bg-navy ca-on-dark">
        <div class="ca-container ca-closing-cta">
            <x-section-heading align="center" theme="dark" :eyebrow="$data['eyebrow'] ?? null" :title="$data['title']" :description="$data['subtitle'] ?? null" />
            <x-cta :cta="$data['cta'] ?? null" :source="$page.'.closing-cta'" size="lg" icon="arrow-right" />
        </div>
    </section>
@endif
