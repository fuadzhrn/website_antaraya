@if ($data['is_active'])
    <section id="ecosystem-roles" class="ca-section ca-bg-alt">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            {{-- Jalur oranye menghubungkan titik tiap pihak: mendatar di desktop, menurun di HP. --}}
            <ol class="ca-roles ca-list-reset" style="--ca-roles-count: {{ count($data['items']) }}">
                @foreach ($data['items'] as $item)
                    <li class="ca-roles__item">
                        <span class="ca-roles__node"><x-icon :name="$item['icon']" size="24" /></span>
                        <div class="ca-roles__card">
                            <h3 class="ca-card-title">{{ $item['title'] }}</h3>
                            <p>{{ $item['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endif
