@if ($data['is_active'])
    <section id="service-coverage" class="ca-section ca-bg-alt">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            <div class="ca-services">
                @foreach ($data['items'] as $item)
                    <article class="ca-service-card">
                        @if ($item['image'])
                            <x-fitted-image :image="$item['image']" />
                        @endif
                        <div class="ca-service-card__body">
                            <h3 class="ca-card-title">{{ $item['title'] }}</h3>
                            <p>{{ $item['text'] }}</p>
                        </div>
                    </article>
                @endforeach

                <x-icon-box class="ca-services__transparency" variant="info" icon="file-text" :title="$data['transparency_title']" :description="$data['transparency_text']" />
            </div>
        </div>
    </section>
@endif
