@if ($data['is_active'])
    <section id="program-profile" class="ca-section">
        <div class="ca-container ca-program">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['text']" />

            <div class="ca-program__value">
                <h3 class="ca-card-title">{{ $data['value_title'] }}</h3>
                <dl>
                    <div>
                        <dt>{{ $data['mitra_title'] }}</dt>
                        <dd>{{ $data['mitra_text'] }}</dd>
                    </div>
                    <div>
                        <dt>{{ $data['driver_title'] }}</dt>
                        <dd>{{ $data['driver_text'] }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>
@endif
