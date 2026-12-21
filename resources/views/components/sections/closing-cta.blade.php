{{--
    CTA penutup (semua halaman): kartu navy yang menindih tepi atas footer.
    $page = slug, untuk data-wa-source. Tombol "Hitung simulasi" tidak tampil
    di halaman Skema & Simulasi karena kalkulatornya ada di halaman itu.
--}}
@props(['data', 'page'])

@if ($data['is_active'])
    <section id="closing-cta" class="ca-closing">
        <div class="ca-container">
            <div class="ca-closing__card ca-on-dark">
                <svg class="ca-closing__road" viewBox="0 0 380 300" preserveAspectRatio="xMaxYMax slice" aria-hidden="true" focusable="false">
                    <path class="ca-closing__asphalt" d="M20 340 Q 250 270 400 20" fill="none" stroke-width="64" />
                    <path class="ca-closing__arc" d="M0 300 Q 210 235 380 0 L380 26 Q 220 250 44 300 Z" />
                </svg>

                <x-section-heading theme="dark" :eyebrow="$data['eyebrow'] ?? null" :title="$data['title']" :description="$data['subtitle'] ?? null" />

                <div class="ca-closing__actions">
                    <x-cta :cta="$data['cta'] ?? null" :source="$page.'.closing-cta'" size="lg" icon="arrow-right" />
                    @if ($page !== 'schemes')
                        <x-button :href="route('schemes').'#calculator'" variant="secondary-on-dark" size="lg" icon="calculator">Hitung simulasi</x-button>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif
