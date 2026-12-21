@if ($data['is_active'])
    <section id="key-figures" class="ca-key-figures ca-bg-navy ca-on-dark">
        <div class="ca-container">
            <h2 class="ca-visually-hidden">{{ $data['title'] }}</h2>

            <dl class="ca-key-figures__list">
                @foreach ($data['figures'] as $figure)
                    <div class="ca-key-figures__item">
                        <dt class="ca-key-figures__label">{{ $figure['label'] }}</dt>
                        <dd class="ca-key-figures__value">{{ $figure['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>
@endif
