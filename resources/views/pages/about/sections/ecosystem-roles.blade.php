@if ($data['is_active'])
    <section id="ecosystem-roles" class="ca-section ca-bg-alt">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            {{-- Alur antar pihak: mendatar di desktop, menurun di HP. --}}
            <ol class="ca-roles ca-list-reset">
                @foreach ($data['items'] as $item)
                    <li class="ca-roles__item">
                        <x-icon-box variant="info" :icon="$item['icon']" :title="$item['title']" :description="$item['text']" />
                        @unless ($loop->last)
                            <x-icon name="arrow-right" size="24" class="ca-roles__arrow" />
                        @endunless
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endif
