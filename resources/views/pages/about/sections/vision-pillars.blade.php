@if ($data['is_active'])
    <section id="vision-pillars" class="ca-section">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" />

            <p class="ca-vision">{{ $data['vision'] }}</p>

            <div class="ca-pillars">
                @foreach ($data['items'] as $item)
                    <x-icon-box :icon="$item['icon']" :title="$item['title']" :description="$item['text']" />
                @endforeach
            </div>
        </div>
    </section>
@endif
