@if ($data['is_active'])
    <section id="partnership-steps" class="ca-section">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            <ol class="ca-steps ca-list-reset">
                @foreach ($data['items'] as $item)
                    <li class="ca-step">
                        <span class="ca-step__number">{{ $loop->iteration }}</span>
                        <div>
                            <h3 class="ca-card-title">{{ $item['title'] }}</h3>
                            <p>{{ $item['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endif
