@if ($data['is_active'])
    <section id="why-electric-fleet" class="ca-section ca-bg-alt">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            <div class="ca-fleet-reasons">
                @foreach ($data['items'] as $item)
                    <x-icon-box :icon="$item['icon']" :title="$item['title']" :description="$item['text']" />
                @endforeach
            </div>

            @if ($data['note'])
                <p class="ca-disclaimer-text ca-mt-4">{{ $data['note'] }}</p>
            @endif
        </div>
    </section>
@endif
