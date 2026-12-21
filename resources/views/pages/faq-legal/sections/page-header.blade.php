{{-- Header "pusat bantuan": judul di kiri, penjelasan singkat di kanan. --}}
@if ($data['is_active'])
    <section id="page-header" class="ca-section-sm ca-bg-alt">
        <div class="ca-container ca-help-header">
            <x-section-heading tag="h1" :eyebrow="$data['eyebrow']" :title="$data['title']" />

            @if ($data['subtitle'])
                <p class="ca-help-header__subtitle">{{ $data['subtitle'] }}</p>
            @endif

            @if ($data['image'])
                <x-illustration :image="$data['image']" sizes="(min-width: 960px) 600px, 100vw" eager />
            @endif
        </div>
    </section>
@endif
