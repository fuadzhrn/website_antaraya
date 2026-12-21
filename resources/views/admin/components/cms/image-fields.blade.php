{{--
    Gambar: ID Media Library + teks alt. $name relatif terhadap "content".
    `path` (tersembunyi) membawa gambar bawaan, yang tampil selama admin
    belum memilih gambar dari Media Library.
--}}
@props(['name', 'label', 'image' => [], 'mediaItems' => []])

@php
    $errorKey = 'content.'.$name;
    $inputName = 'content['.str_replace('.', '][', $name).']';
    $mediaId = old($errorKey.'.media_id', $image['media_id'] ?? null);
    $path = $image['path'] ?? null;
    $selected = $mediaId ? (collect($mediaItems)->firstWhere('id', (int) $mediaId) ?? \App\Models\Media::find($mediaId)) : null;
@endphp

<fieldset class="ca-admin-cms-group">
    <legend class="ca-admin-cms-group__legend">{{ $label }}</legend>

    @if ($path)
        <p class="ca-admin-cms-default-image">
            <img src="{{ asset_v($path) }}" alt="" loading="lazy">
            <span>Gambar bawaan, dipakai bila belum memilih dari Media Library.</span>
        </p>
        <input type="hidden" name="{{ $inputName }}[path]" value="{{ $path }}">
    @endif

    <x-admin::media-picker :name="$inputName.'[media_id]'" :selected-media="$selected" :media-items="$mediaItems" />
    @error($errorKey.'.media_id') <p class="ca-admin-field__error" role="alert">{{ $message }}</p> @enderror

    <x-admin::cms.text-field :name="$name.'.alt'" label="Teks alternatif gambar" :value="$image['alt'] ?? null" :max="255" helper="Menjelaskan isi gambar untuk pembaca layar dan mesin pencari." />
</fieldset>
