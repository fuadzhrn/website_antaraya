@if ($data['is_active'])
    <section id="classes" class="ca-section">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            {{-- HP & tablet: bergeser horizontal (scroll-snap); desktop: baris besar berselang-seling. --}}
            <ul class="ca-classes ca-list-reset">
                @foreach ($data['items'] as $item)
                    <li id="{{ $item['id'] }}" class="ca-class-card">
                        @if ($item['image'])
                            <x-fitted-image :image="$item['image']" />
                        @endif

                        <div class="ca-class-card__body">
                            <span class="ca-class-card__badge">{{ $item['badge'] }}</span>
                            <h3 class="ca-card-title">{{ $item['name'] }}</h3>
                            @if ($item['example'])
                                <p class="ca-class-card__example">{{ $data['example_label'] }}: {{ $item['example'] }}</p>
                            @endif
                            <p class="ca-class-card__deposit">
                                <span>{{ $data['deposit_label'] }}</span>
                                <strong>{{ $item['deposit'] }}</strong> per hari
                            </p>
                            <p class="ca-class-card__text">{{ $item['text'] }}</p>

                            <x-whatsapp-button audience="umum" source="fleet.classes" variant="secondary" :message="$item['message']">{{ $data['whatsapp_label'] }}<span class="ca-visually-hidden">: {{ $item['name'] }}</span></x-whatsapp-button>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
