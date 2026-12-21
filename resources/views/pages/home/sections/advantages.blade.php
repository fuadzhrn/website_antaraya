@if ($data['is_active'])
    <section id="advantages" class="ca-section">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            <div class="ca-advantages">
                @foreach ($data['items'] as $item)
                    <x-icon-box :icon="$item['icon']" :title="$item['title']" :description="$item['text']" />
                @endforeach
            </div>
        </div>
    </section>
@endif
