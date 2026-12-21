@if ($data['is_active'])
    <section id="partnership-summary" class="ca-section">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            <div class="ca-summary-layout">
                @if ($data['image'])
                    <x-illustration :image="$data['image']" sizes="(min-width: 640px) 600px, 100vw" />
                @endif

                <div class="ca-summary">
                    <dl class="ca-summary__side ca-summary__side--navy">
                        <div><dt>{{ $data['fee_label'] }}</dt><dd>{{ $data['fee'] }}</dd></div>
                        <div><dt>{{ $data['down_payment_label'] }}</dt><dd>{{ $data['down_payment'] }}</dd></div>
                    </dl>
                    <dl class="ca-summary__side ca-summary__side--orange">
                        <div><dt>{{ $data['term_label'] }}</dt><dd>{{ $data['term'] }}</dd></div>
                        <div><dt>{{ $data['quota_label'] }}</dt><dd>{{ $data['quota'] }}</dd></div>
                    </dl>
                </div>
            </div>

            @if ($data['cta'])
                <div class="ca-mt-8"><x-cta :cta="$data['cta']" source="home.partnership-summary" variant="secondary" icon="arrow-right" /></div>
            @endif
        </div>
    </section>
@endif
