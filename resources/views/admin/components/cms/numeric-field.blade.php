{{--
    Input angka mentah (tidak pernah string terformat) + pratinjau format
    langsung di bawahnya: Rp / hari / bulan / tahun / unit / driver / %.
    Pratinjau (public/assets/admin/js/admin-numeric-preview.js) hanya
    memformat nilai yang diketik; validasi tetap di server.

    Dua mode:
    - value-only (dipakai Pengaturan Website): satu input bernama $name.
    - default (section CMS): tiga input {label, value, helper} di bawah
      $namePrefix.

    $format wajib salah satu format SimulationFormatterService.
--}}
@props([
    'format',
    'fieldLabel',
    'valueOnly' => false,

    // mode value-only
    'name' => null,
    'errorKey' => null,
    'value' => null,
    'error' => null,
    'helper' => null,
    'required' => false,
    'emptyText' => '—',

    // mode default
    'namePrefix' => null,
    'errorKeyPrefix' => null,
    'values' => [],
    'labelMax' => 100,
    'helperMax' => 300,
])

@php
    $unitLabels = [
        'rupiah' => 'Rupiah', 'percentage' => 'Persen', 'days' => 'Hari', 'months' => 'Bulan',
        'years' => 'Tahun', 'units' => 'Unit', 'drivers' => 'Driver', 'integer' => 'Angka',
    ];

    $inputName = $valueOnly ? $name : $namePrefix.'[value]';
    $inputKey = $valueOnly ? $errorKey : $errorKeyPrefix.'.value';
    $inputValue = old($inputKey, $valueOnly ? $value : ($values['value'] ?? ''));
    $inputError = $error ?? $errors->first($inputKey);
@endphp

<div class="ca-admin-numeric-field" data-numeric-field data-numeric-format="{{ $format }}" data-numeric-empty="{{ $emptyText }}">
    @unless ($valueOnly)
        <p class="ca-admin-numeric-field__title">{{ $fieldLabel }}</p>

        <x-admin::form.field :name="$errorKeyPrefix.'.label'" label="Label Tampilan">
            <x-admin::form.input
                :name="$namePrefix.'[label]'"
                :error-key="$errorKeyPrefix.'.label'"
                :value="$values['label'] ?? ''"
                :maxlength="$labelMax"
            />
        </x-admin::form.field>
    @endunless

    <x-admin::form.field
        :name="$inputKey"
        :label="$valueOnly ? $fieldLabel : 'Nilai ('.($unitLabels[$format] ?? 'Angka').')'"
        :required="$required"
        :helper="$helper"
        :error="$inputError"
    >
        <div class="ca-admin-numeric-field__row">
            <input
                type="number"
                inputmode="{{ $format === 'percentage' ? 'decimal' : 'numeric' }}"
                min="0"
                step="{{ $format === 'percentage' ? '0.01' : '1' }}"
                name="{{ $inputName }}"
                id="{{ $inputKey }}"
                value="{{ $inputValue }}"
                @required($required)
                @if ($inputError) aria-invalid="true" aria-describedby="{{ $inputKey }}-error" @elseif ($helper) aria-describedby="{{ $inputKey }}-helper" @endif
                class="ca-admin-field__control"
                data-numeric-input
            >
            <output class="ca-admin-numeric-field__preview" for="{{ $inputKey }}" data-numeric-preview>{{ $emptyText }}</output>
        </div>
    </x-admin::form.field>

    @unless ($valueOnly)
        <x-admin::form.field :name="$errorKeyPrefix.'.helper'" label="Helper / Keterangan">
            <x-admin::form.textarea
                :name="$namePrefix.'[helper]'"
                :error-key="$errorKeyPrefix.'.helper'"
                :value="$values['helper'] ?? ''"
                :maxlength="$helperMax"
                rows="2"
            />
        </x-admin::form.field>
    @endunless
</div>
