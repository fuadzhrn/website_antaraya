@if ($data['is_active'])
    <section id="ecosystem" class="ca-section ca-bg-alt">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            @foreach (['apps', 'brands'] as $group)
                @if ($data[$group])
                    <h3 class="ca-ecosystem__label">{{ $data[$group.'_label'] }}</h3>
                    <ul class="ca-ecosystem__logos ca-list-reset">
                        @foreach ($data[$group] as $item)
                            <li>
                                @if ($item['logo'])
                                    <img src="{{ $item['logo']['src'] }}" alt="{{ $item['logo']['alt'] }}" width="{{ $item['logo']['width'] }}" height="{{ $item['logo']['height'] }}" loading="lazy">
                                @else
                                    <span>{{ $item['name'] }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            @endforeach
        </div>
    </section>
@endif
