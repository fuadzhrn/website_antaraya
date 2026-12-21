@if ($data['is_active'])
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
            <svg class="ca-hero__road" viewBox="0 0 1440 290" preserveAspectRatio="xMidYMax slice" aria-hidden="true" focusable="false">
                <path class="ca-hero__arc" d="M60 248 Q 560 60 1440 30 L1440 54 Q 600 88 150 248 Z" />
                <path class="ca-hero__asphalt" d="M0 234 Q 720 198 1440 234 L1440 290 L0 290 Z" />
                <path class="ca-hero__line" d="M0 264 Q 720 230 1440 264" fill="none" stroke-width="5" stroke-dasharray="34 26" />
            </svg>

            <div class="ca-hero__fleet">
                @foreach (['image_left' => 'left', 'image_center' => 'center', 'image_right' => 'right'] as $field => $position)
                    @if ($data[$field])
                        <img
                            class="ca-hero__image ca-hero__image--{{ $position }}"
                            src="{{ $data[$field]['src'] }}"
                            alt="{{ $data[$field]['alt'] }}"
                            width="{{ $data[$field]['width'] }}"
                            height="{{ $data[$field]['height'] }}"
                        >
                    @endif
                @endforeach
            </div>

            <p class="ca-hero__note">{{ $data['note'] }}</p>
        </div>
    </section>
@endif
