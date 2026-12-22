@if ($data['is_active'])
    {{-- Gambar terbesar di layar pertama (LCP): diunduh paling awal. --}}
    @if ($data['image_center'])
        @push('preload')
            <link rel="preload" as="image" href="{{ $data['image_center']['src'] }}" fetchpriority="high">
        @endpush
    @endif

    <section id="hero" class="ca-hero">
        <div class="ca-container ca-hero__copy">
            @if ($data['eyebrow'])
                <p class="ca-hero__eyebrow {{ $data['eyebrow_mobile'] ? 'ca-hero__desktop-only' : '' }}">{{ $data['eyebrow'] }}</p>
            @endif
            @if ($data['eyebrow_mobile'])
                <p class="ca-hero__eyebrow ca-hero__mobile-only">{{ $data['eyebrow_mobile'] }}</p>
            @endif

            <h1 class="ca-hero__title">{{ $data['title'] }} @if ($data['title_highlight'])<span>{{ $data['title_highlight'] }}</span>@endif</h1>

            @if ($data['subtitle'])
                <p class="ca-hero__subtitle {{ $data['subtitle_mobile'] ? 'ca-hero__desktop-only' : '' }}">{{ $data['subtitle'] }}</p>
            @endif
            @if ($data['subtitle_mobile'])
                <p class="ca-hero__subtitle ca-hero__mobile-only">{{ $data['subtitle_mobile'] }}</p>
            @endif

            <div class="ca-hero__actions">
                <x-cta :cta="$data['primary_cta']" source="home.hero" icon="arrow-right" />
                <x-cta :cta="$data['secondary_cta']" source="home.hero" variant="secondary" />
            </div>
        </div>

        <div class="ca-hero__visual">
            {{-- Lengkungan oranye dari logo + jalan navy bergaris putih --}}
            <x-road class="ca-hero__road" />

            <div class="ca-hero__fleet">
                @foreach (['image_left' => 'left', 'image_center' => 'center', 'image_right' => 'right'] as $field => $position)
                    @if ($data[$field])
                        <img
                            class="ca-hero__image ca-hero__image--{{ $position }}"
                            src="{{ $data[$field]['src'] }}"
                            alt="{{ $data[$field]['alt'] }}"
                            width="{{ $data[$field]['width'] }}"
                            height="{{ $data[$field]['height'] }}"
                            @if ($position === 'center') fetchpriority="high" @endif
                        >
                    @endif
                @endforeach
            </div>

            @if ($data['note'])
                <p class="ca-hero__note">{{ $data['note'] }}</p>
            @endif
        </div>
    </section>
@endif
