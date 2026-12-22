@php
    $partnership = app(\App\Services\PartnershipSettingsService::class);
    $calculator = $partnership->publishedCalculator();
    $published = $partnership->published();
    $rupiah = fn (int $value) => app(\App\Services\SimulationFormatterService::class)->formatRupiah($value);

    $sentences = [
        'Biaya kemitraan {biaya_kemitraan} dengan DP {dp_kemitraan}, masa kemitraan {masa_kemitraan}, kuota hingga {kuota_unit}.',
        'Driver mendapat motor listrik baru tanpa DP dan menyetor {setoran_swap_min}–{setoran_maxi_max} per hari selama ±{tenor_bulan}.',
        'Pembagian setoran: {persen_penyedia_motor} untuk penyedia motor; sisanya dibagi {persen_mitra} Mitra dan {persen_antaraya} ANTARAYA.',
        'Tidak lolos BI Checking (COL-5): biaya tambahan {biaya_bi_checking}.',
        'Placeholder tidak dikenal dibiarkan: {contoh_tidak_dikenal}. HTML di-escape: <b>tebal</b>.',
    ];
@endphp

<section id="partnership" class="ca-section ca-styleguide-section">
    <div class="ca-container">
        <x-section-heading
            eyebrow="Fondasi kemitraan"
            title="Angka, mesin hitung, placeholder, dan WhatsApp"
            description="Semua nilai dari Pengaturan Website yang sudah dipublikasikan. Simulasi adalah estimasi, bukan jaminan."
        />

        <h2 class="ca-styleguide-section__title ca-card-title">Nilai yang tayang</h2>
        <div class="ca-sg-table-wrap" tabindex="0" role="region" aria-label="Nilai kemitraan yang tayang">
            <table class="ca-sg-table">
                <thead><tr><th scope="col">Label</th><th scope="col">Placeholder</th><th scope="col">Nilai</th></tr></thead>
                <tbody>
                    @foreach ($partnership->fields() as $key => $field)
                        <tr>
                            <td>{{ $field['label'] }}</td>
                            <td><code>{{ '{'.$key.'}' }}</code></td>
                            <td>{{ $partnership->display($key, $published[$key]) }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td>Bagi hasil ANTARAYA (dihitung)</td>
                        <td><code>{persen_antaraya}</code></td>
                        <td>{{ app(\App\Services\PartnershipTextService::class)->plain('{persen_antaraya}') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2 class="ca-styleguide-section__title ca-card-title">Hasil PartnershipCalculator (setoran acuan)</h2>
        <div class="ca-sg-table-wrap" tabindex="0" role="region" aria-label="Hasil simulasi kemitraan">
            <table class="ca-sg-table">
                <thead>
                    <tr>
                        <th scope="col">Kelas &amp; setoran</th>
                        <th scope="col">Driver</th>
                        <th scope="col">Laba kotor</th>
                        <th scope="col">Penyedia</th>
                        <th scope="col">Laba bersih</th>
                        <th scope="col">Mitra</th>
                        <th scope="col">ANTARAYA</th>
                        <th scope="col">Pendapatan mitra / bulan</th>
                        <th scope="col">Total selama tenor</th>
                        <th scope="col">BEP</th>
                        <th scope="col">Minimal driver</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($partnership->examples($calculator, [1, 3, 10, $calculator->kuotaUnit()]) as $row)
                        <tr>
                            <td>{{ $row['kelas_label'] }} · {{ $row['setoran'] }}</td>
                            <td>{{ $row['hasil']['jumlah_driver_aktif'] }}</td>
                            <td>{{ $rupiah($row['hasil']['laba_kotor']) }}</td>
                            <td>{{ $rupiah($row['hasil']['porsi_penyedia']) }}</td>
                            <td>{{ $rupiah($row['hasil']['laba_bersih']) }}</td>
                            <td>{{ $rupiah($row['hasil']['bagian_mitra']) }}</td>
                            <td>{{ $rupiah($row['hasil']['bagian_antaraya']) }}</td>
                            <td><strong>{{ $row['pendapatan_mitra'] }}</strong></td>
                            <td>{{ $rupiah($row['hasil']['total_selama_tenor']) }}</td>
                            <td>{{ $row['bep'] }}</td>
                            <td>{{ $row['hasil']['minimal_driver_bep_dalam_tenor'] ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="ca-body-sm ca-mt-4">Laba kotor sampai ANTARAYA adalah nilai per satu driver per bulan.</p>

        <h2 class="ca-styleguide-section__title ca-card-title">partnership_text()</h2>
        <dl class="ca-sg-pairs">
            @foreach ($sentences as $sentence)
                <div>
                    <dt><code>{{ $sentence }}</code></dt>
                    <dd>{{ app(\App\Services\PartnershipTextService::class)->plain($sentence) }}</dd>
                </div>
            @endforeach
        </dl>

        <h2 class="ca-styleguide-section__title ca-card-title">Tombol WhatsApp</h2>
        <dl class="ca-sg-pairs">
            @foreach (['mitra' => 'primary', 'driver' => 'secondary', 'umum' => 'primary'] as $audience => $variant)
                <div>
                    <dt><x-whatsapp-button :audience="$audience" :variant="$variant" :source="'styleguide.partnership'">Konsultasi ({{ $audience }})</x-whatsapp-button></dt>
                    <dd><code>{{ whatsapp_url($audience) ?: 'Nomor WhatsApp belum diisi' }}</code></dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
