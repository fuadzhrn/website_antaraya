{{--
    Satu field teks konten section. $name relatif terhadap "content",
    memakai titik: "title", "items.0.text". rows > 1 menjadi textarea.
--}}
@props(['name', 'label', 'value' => null, 'max' => 160, 'rows' => 1, 'required' => false, 'helper' => null])

@php
    $errorKey = 'content.'.$name;
    $inputName = 'content['.str_replace('.', '][', $name).']';
@endphp

<x-admin::form.field :name="$errorKey" :label="$label" :required="$required" :helper="$helper">
    @if ($rows > 1)
        <x-admin::form.textarea :name="$inputName" :error-key="$errorKey" :value="$value" :rows="$rows" :maxlength="$max" :helper="$helper" />
    @else
        <x-admin::form.input :name="$inputName" :error-key="$errorKey" :value="$value" :maxlength="$max" :helper="$helper" />
    @endif
</x-admin::form.field>
