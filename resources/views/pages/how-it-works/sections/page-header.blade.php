{{-- Header minimalis: angka besar (jumlah langkah) hanya hiasan, judul sudah menyebutkannya. --}}
@if ($data['is_active'])
    <section id="page-header" class="ca-section-sm">
        <div class="ca-container ca-steps-header">
            <span class="ca-steps-header__number" aria-hidden="true">{{ $data['step_count'] }}</span>
            <x-section-heading tag="h1" :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            @if ($data['image'])
                <x-illustration class="ca-steps-header__image" :image="$data['image']" sizes="(min-width: 960px) 400px, 100vw" eager />
            @endif
        </div>
    </section>
@endif
