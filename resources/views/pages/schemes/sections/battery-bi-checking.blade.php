@if ($data['is_active'])
    <section id="battery-bi-checking" class="ca-section ca-bg-alt">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            <div class="ca-battery-bi">
                <x-icon-box variant="info" icon="battery-charging" :title="$data['battery_title']" :description="$data['battery_text']" />

                <div class="ca-battery-bi__card">
                    <x-icon-box variant="info" icon="shield-check" :title="$data['bi_title']" :description="$data['bi_text']" />
                    <p class="ca-battery-bi__fee"><span>{{ $data['fee_label'] }}</span> <strong>{{ $data['fee'] }}</strong></p>
                </div>
            </div>
        </div>
    </section>
@endif
