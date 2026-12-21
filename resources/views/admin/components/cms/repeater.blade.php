{{--
    Daftar item yang bisa ditambah, dihapus, dan diurutkan
    (admin-section-editor.js). Batas jumlah item dari config/cms.php.

    itemView menerima: $item (data), $base ("items.0", relatif terhadap
    "content"), dan $mediaItems.
--}}
@props(['page', 'sectionKey', 'name', 'label', 'items' => [], 'itemView', 'addLabel' => 'Tambah item', 'mediaItems' => []])

@php
    ['min' => $min, 'max' => $max] = \App\Support\CmsPages::repeaterLimits($page->slug, $sectionKey, $name);
    $rows = array_values((array) (old() ? old('content.'.$name, []) : $items));
@endphp

<fieldset class="ca-admin-repeater" data-repeater="{{ $name }}" data-min="{{ $min }}" data-max="{{ $max }}">
    <legend class="ca-admin-cms-group__legend">{{ $label }}</legend>
    <p class="ca-admin-field__helper">{{ $min === $max ? "Tepat {$max}" : ($min > 0 ? "{$min} sampai {$max}" : "Maksimal {$max}") }} item. Urutan di sini = urutan di website.</p>
    @error('content.'.$name) <p class="ca-admin-field__error" role="alert">{{ $message }}</p> @enderror

    <div data-repeater-list>
        @foreach ($rows as $index => $item)
            @include('admin.pages.partials.repeater-item', ['base' => "{$name}.{$index}"])
        @endforeach
    </div>

    <template data-repeater-template>
        @include('admin.pages.partials.repeater-item', ['base' => "{$name}.__INDEX__", 'item' => []])
    </template>

    <x-admin::button variant="outline" size="sm" icon="plus" data-repeater-add>{{ $addLabel }}</x-admin::button>
</fieldset>
