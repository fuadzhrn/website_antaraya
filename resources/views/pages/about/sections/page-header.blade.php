{{-- Header "split foto": teks di kiri, foto di kanan; di HP foto di bawah teks. --}}
@if ($data['is_active'])
    <section id="page-header" class="ca-section-sm ca-bg-alt">
        <div class="ca-container ca-about-header">
            <x-section-heading tag="h1" :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            @if ($data['image'])
                <x-illustration :image="$data['image']" sizes="(min-width: 960px) 600px, 100vw" eager />
            @endif
        </div>
    </section>
@endif
