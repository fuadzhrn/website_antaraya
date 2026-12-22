{{--
    Hasil awal dirender server dari PartnershipCalculator (SchemesPresenter),
    jadi angka tetap benar tanpa JavaScript; form GET membuat simulasi tetap
    bisa dihitung ulang. calculator.js hanya memperbarui elemen data-money /
    data-output di bawah.
--}}
@if ($data['is_active'])
    @php
        $current = $data['classes'][$data['state']['kelas']];
        $money = $data['money'];
    @endphp

    <section id="calculator" @class(['ca-section', 'ca-calculator-section', 'ca-calculator-section--overlap' => $data['overlap']])>
        <div class="ca-container">
            <div class="ca-calculator-card">
                <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

                <div class="ca-calculator" data-calculator data-module="{{ asset_v('assets/js/pages/schemes/partnership-calculator.js') }}">
                    <script type="application/json" nonce="{{ csp_nonce() }}" data-calculator-config>@json($data['config'])</script>

                    <form class="ca-calculator__inputs" method="GET" action="#calculator" autocomplete="off">
                        <fieldset class="ca-calculator__classes">
                            <legend class="ca-label">Kelas motor</legend>
                            @foreach ($data['classes'] as $key => $class)
                                <label class="ca-calculator__class">
                                    <input type="radio" name="kelas" value="{{ $key }}" class="ca-visually-hidden" @checked($key === $data['state']['kelas'])>
                                    <span>
                                        <strong>{{ $class['label'] }}</strong>
                                        <small>{{ $class['range'] }}/hari</small>
                                    </span>
                                </label>
                            @endforeach
                        </fieldset>

                        <div class="ca-calculator__field">
                            <div class="ca-calculator__field-head">
                                <label for="calc-setoran" class="ca-label">Setoran harian driver</label>
                                <span class="ca-calculator__field-value" data-money="setoran_harian">{{ $money['setoran_harian'] }}</span>
                            </div>
                            <input type="range" id="calc-setoran" name="setoran" min="{{ $current['min'] }}" max="{{ $current['max'] }}" step="{{ $current['step'] }}" value="{{ $data['state']['setoran'] }}" aria-valuetext="{{ $money['setoran_harian'] }}">
                        </div>

                        <div class="ca-calculator__field">
                            <div class="ca-calculator__field-head">
                                <label for="calc-driver" class="ca-label">Jumlah driver aktif</label>
                                {{-- Aktif setelah calculator.js berjalan; tanpa JS cukup memakai slider. --}}
                                <input type="number" id="calc-driver-number" class="ca-calculator__number" inputmode="numeric" min="1" max="{{ $data['quota'] }}" step="1" value="{{ $data['state']['driver'] }}" aria-label="Jumlah driver aktif, ketik angka" disabled>
                            </div>
                            <input type="range" id="calc-driver" name="driver" min="1" max="{{ $data['quota'] }}" step="1" value="{{ $data['state']['driver'] }}">
                        </div>

                        <p class="ca-calculator__days">
                            <span class="ca-label">Hari operasional</span>
                            <strong>{{ $data['days'] }} hari / bulan</strong>
                            @if ($data['days_note'])<small>{{ $data['days_note'] }}</small>@endif
                        </p>

                        <noscript><x-button type="submit" variant="primary">Hitung ulang</x-button></noscript>
                    </form>

                    <div class="ca-calculator__results">
                        <div class="ca-calculator__breakdown">
                            <h3 class="ca-card-title">Per 1 driver per bulan</h3>

                            <dl class="ca-calculator__steps">
                                <div>
                                    <dt>Laba kotor <small><span data-money="setoran_harian">{{ $money['setoran_harian'] }}</span> × {{ $data['days'] }} hari</small></dt>
                                    <dd data-money="laba_kotor">{{ $money['laba_kotor'] }}</dd>
                                </div>
                                <div>
                                    <dt>Porsi penyedia motor ({{ $data['provider_percent'] }}) <small>± <span data-money="porsi_penyedia_harian">{{ $money['porsi_penyedia_harian'] }}</span>/hari</small></dt>
                                    <dd>− <span data-money="porsi_penyedia">{{ $money['porsi_penyedia'] }}</span></dd>
                                </div>
                                <div class="ca-calculator__total">
                                    <dt>Laba bersih <small>± <span data-money="laba_bersih_harian">{{ $money['laba_bersih_harian'] }}</span>/hari</small></dt>
                                    <dd data-money="laba_bersih">{{ $money['laba_bersih'] }}</dd>
                                </div>
                                <div class="ca-calculator__share">
                                    <dt>Bagian ANTARAYA ({{ $data['antaraya_percent'] }}) <small>± <span data-money="bagian_antaraya_harian">{{ $money['bagian_antaraya_harian'] }}</span>/hari</small></dt>
                                    <dd data-money="bagian_antaraya">{{ $money['bagian_antaraya'] }}</dd>
                                </div>
                                <div class="ca-calculator__share ca-calculator__share--mitra">
                                    <dt>Bagian mitra ({{ $data['mitra_percent'] }}) <small>± <span data-money="bagian_mitra_harian">{{ $money['bagian_mitra_harian'] }}</span>/hari</small></dt>
                                    <dd data-money="bagian_mitra">{{ $money['bagian_mitra'] }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="ca-calculator__projection ca-on-dark">
                            <h3 class="ca-calculator__projection-title">Proyeksi mitra untuk <span data-output="driver">{{ $data['state']['driver'] }}</span> driver aktif</h3>

                            <dl>
                                <div class="ca-calculator__projection-main">
                                    <dt>Pendapatan mitra per bulan</dt>
                                    <dd data-money="pendapatan_mitra_bulanan">{{ $money['pendapatan_mitra_bulanan'] }}</dd>
                                </div>
                                <div>
                                    <dt>Estimasi BEP</dt>
                                    <dd>
                                        <span data-output="bep">{{ $data['bep']['bep'] }}</span>
                                        <small data-output="minimal" @if (! $data['bep']['minimal_driver']) hidden @endif>{{ $data['bep']['minimal_driver'] }}</small>
                                    </dd>
                                </div>
                                <div>
                                    <dt>Total selama tenor {{ $data['tenor'] }} bulan</dt>
                                    <dd data-money="total_selama_tenor">{{ $money['total_selama_tenor'] }}</dd>
                                </div>
                            </dl>
                        </div>

                        <p class="ca-disclaimer-text">{{ $data['disclaimer'] }}</p>

                        <x-whatsapp-button audience="mitra" source="schemes.calculator" :message="$data['message']" data-calculator-whatsapp>{{ $data['whatsapp_label'] }}</x-whatsapp-button>

                        <p class="ca-visually-hidden" aria-live="polite" data-output="summary"></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
