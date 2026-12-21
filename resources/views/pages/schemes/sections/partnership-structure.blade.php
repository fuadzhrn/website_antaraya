@if ($data['is_active'])
    <section id="partnership-structure" class="ca-section">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            <div class="ca-structure__figures">
                @foreach ($data['figures'] as $figure)
                    <x-stat-item :value="$figure['value']" :label="$figure['label']" />
                @endforeach
            </div>

            <div class="ca-structure__details">
                <div class="ca-structure__battery">
                    <span class="ca-icon-chip ca-icon-chip--info"><x-icon name="battery-charging" size="24" /></span>
                    <h3 class="ca-card-title">{{ $data['battery_title'] }}</h3>
                    <p>{{ $data['battery_text'] }}</p>
                </div>

                <div class="ca-distribution">
                    <h3 class="ca-card-title">{{ $data['distribution_title'] }}</h3>

                    {{-- Batang hanya visual; label dan persentase ada di daftar di bawahnya. --}}
                    <div class="ca-distribution__bar" aria-hidden="true">
                        @foreach ($data['distribution'] as $part)
                            @if ($part['value'] > 0)
                                <span class="ca-distribution__part ca-distribution__part--{{ $part['key'] }}" style="flex-grow: {{ $part['value'] }}">{{ $part['display'] }}</span>
                            @endif
                        @endforeach
                    </div>

                    <ul class="ca-distribution__legend ca-list-reset">
                        @foreach ($data['distribution'] as $part)
                            <li>
                                <span class="ca-distribution__swatch ca-distribution__part--{{ $part['key'] }}" aria-hidden="true"></span>
                                <span>{{ $part['label'] }}</span>
                                <strong>{{ $part['display'] }}</strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endif
