{{--
    Grup `partnership` — alur draft -> publish (PartnershipSettingsService).
    Form terpisah dari pengaturan lain, yang tetap langsung tersimpan.
--}}
@php
    $partnershipErrors = $errors->getBag('partnership');
@endphp

<section id="partnership" class="ca-admin-settings-group">
    <h2 class="ca-admin-settings-group__title">{{ $partnership['label'] }}</h2>

    <div class="ca-admin-partnership-status">
        @if ($partnership['draft'])
            <x-admin::status-badge variant="draft">Ada draft belum dipublikasikan</x-admin::status-badge>
            <p>
                {{ count($partnership['changes']) }} nilai berbeda dari yang tayang.
                Disimpan {{ $partnership['draft']->updated_at->translatedFormat('d F Y, H:i') }}
                @if ($partnership['draft']->updatedBy) oleh {{ $partnership['draft']->updatedBy->name }}@endif.
                Website masih memakai angka lama.
            </p>
        @else
            <x-admin::status-badge variant="published">Semua nilai sudah tayang</x-admin::status-badge>
            <p>Perubahan di sini disimpan sebagai draft dulu, lalu dipublikasikan.</p>
        @endif
    </div>

    @if ($partnershipErrors->any())
        <div class="ca-admin-partnership-errors" role="alert">
            Draft belum tersimpan. Ada {{ $partnershipErrors->count() }} nilai yang perlu diperbaiki.
        </div>
    @endif

    <form id="partnership-form" method="POST" action="{{ route('admin.settings.partnership.draft') }}" data-partnership-form novalidate>
        @csrf
        @method('PATCH')

        @foreach ($partnership['sections'] as $sectionKey => $sectionLabel)
            <fieldset class="ca-admin-partnership-fieldset">
                <legend class="ca-admin-partnership-fieldset__legend">{{ $sectionLabel }}</legend>

                <div class="ca-admin-partnership-grid ca-admin-partnership-grid--{{ $sectionKey }}">
                    @foreach ($partnership['fields'] as $key => $field)
                        @continue($field['section'] !== $sectionKey)

                        <x-admin::cms.numeric-field
                            value-only
                            :format="$field['format']"
                            :field-label="$field['label']"
                            :name="'partnership['.$key.']'"
                            :error-key="'partnership.'.$key"
                            :value="$partnership['values'][$key]"
                            :error="$partnershipErrors->first($key) ?: null"
                            :helper="$field['helper'] ?? null"
                            :required="! in_array('nullable', $field['rules'], true)"
                            :empty-text="$field['empty_text'] ?? '—'"
                        />
                    @endforeach
                </div>
            </fieldset>
        @endforeach
    </form>

    <div class="ca-admin-partnership-actions">
        <x-admin::button type="submit" form="partnership-form" variant="primary" icon="save">Simpan draft</x-admin::button>

        @if ($partnership['draft'])
            <x-admin::confirm-dialog
                id="partnership-publish"
                title="Publikasikan angka kemitraan?"
                message="Angka dari draft langsung dipakai di seluruh website: teks, kalkulator, dan pesan WhatsApp."
                :form-action="route('admin.settings.partnership.publish')"
                form-method="PATCH"
                confirm-label="Publikasikan"
                trigger-label="Publikasikan"
                trigger-icon="upload-cloud"
                variant="primary"
            />

            <x-admin::confirm-dialog
                id="partnership-discard"
                title="Buang draft?"
                message="Semua perubahan di draft dihapus. Angka di website tidak berubah."
                :form-action="route('admin.settings.partnership.discard')"
                form-method="DELETE"
                confirm-label="Buang draft"
                trigger-label="Buang draft"
                trigger-icon="undo-2"
            />
        @endif

        <span class="ca-admin-settings-actionbar__status" data-partnership-status hidden>
            Ada perubahan yang belum disimpan sebagai draft.
        </span>
    </div>

    {{-- CONTOH HASIL — dihitung server dari draft tersimpan (atau nilai tayang) --}}
    <div class="ca-admin-partnership-examples">
        <h3 class="ca-admin-partnership-fieldset__legend">
            Contoh hasil ({{ $partnership['draft'] ? 'memakai draft' : 'memakai nilai tayang' }})
        </h3>
        <p class="ca-admin-field__helper">
            Setoran acuan tiap kelas. Estimasi, bukan jaminan. Bagi hasil ANTARAYA: {{ $partnership['persen_antaraya'] }}.
        </p>

        <div class="ca-admin-table-wrapper">
            <table class="ca-admin-table">
                <thead>
                    <tr>
                        <th scope="col">Kelas &amp; setoran acuan</th>
                        <th scope="col">Driver aktif</th>
                        <th scope="col">Bagian mitra per driver / bulan</th>
                        <th scope="col">Pendapatan mitra / bulan</th>
                        <th scope="col" class="ca-admin-partnership-examples__bep">Estimasi BEP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($partnership['examples'] as $row)
                        <tr>
                            <td>{{ $row['kelas_label'] }}<br><strong>{{ $row['setoran'] }}/hari</strong></td>
                            <td>{{ $row['driver'] }}</td>
                            <td>{{ $row['bagian_mitra'] }}</td>
                            <td><strong>{{ $row['pendapatan_mitra'] }}</strong></td>
                            <td class="ca-admin-partnership-examples__bep">
                                <span class="ca-admin-partnership-examples__line">{{ $row['bep'] }}</span>
                                @if ($row['minimal_driver_short'])
                                    <small class="ca-admin-partnership-examples__line" title="{{ $row['minimal_driver'] }}">{{ $row['minimal_driver_short'] }}</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if ($partnership['history']->isNotEmpty())
        <details class="ca-admin-partnership-history">
            <summary>Riwayat publikasi ({{ $partnership['history']->count() }} terakhir)</summary>

            @foreach ($partnership['history'] as $log)
                <p class="ca-admin-partnership-history__meta">
                    {{ $log->created_at->translatedFormat('d F Y, H:i') }}@if ($log->causer) oleh {{ $log->causer->name }}@endif
                </p>
                <ul>
                    @foreach ($log->changes ?? [] as $key => $change)
                        <li>
                            {{ $partnership['fields'][$key]['label'] ?? $key }}:
                            {{ $partnership['display']($key, $change['old']) }} → <strong>{{ $partnership['display']($key, $change['new']) }}</strong>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </details>
    @endif
</section>
