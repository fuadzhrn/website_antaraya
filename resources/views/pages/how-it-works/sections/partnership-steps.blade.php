{{-- Jalur berliku untuk tepat 5 langkah (config/cms.php): titik di x=80 dan x=240 pada viewBox. --}}
@if ($data['is_active'])
    <section id="partnership-steps" class="ca-section ca-bg-alt">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            <div class="ca-steps">
                <svg class="ca-steps__road" viewBox="0 0 320 900" preserveAspectRatio="none" fill="none" aria-hidden="true" focusable="false">
                    @foreach (['asphalt', 'line'] as $layer)
                        <path class="ca-steps__{{ $layer }}" vector-effect="non-scaling-stroke" d="M160 0 C160 45 80 45 80 90 C80 180 240 180 240 270 C240 360 80 360 80 450 C80 540 240 540 240 630 C240 720 80 720 80 810 C80 855 160 855 160 900" />
                    @endforeach
                </svg>

                <ol class="ca-steps__list ca-list-reset">
                    @foreach ($data['items'] as $item)
                        <li class="ca-step">
                            <span class="ca-step__number">{{ $loop->iteration }}</span>
                            <div class="ca-step__text">
                                <h3 class="ca-card-title">{{ $item['title'] }}</h3>
                                <p>{{ $item['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>
@endif
