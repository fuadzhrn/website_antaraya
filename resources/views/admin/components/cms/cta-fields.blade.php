{{--
    Satu tombol (CTA) format CLAUDE.md 5A: {label, type, target, audience, message}.
    $name relatif terhadap "content". Grup yang tidak sesuai jenis tombol
    disembunyikan & dinonaktifkan (tidak ikut terkirim) oleh
    admin-section-editor.js.
--}}
@props(['name', 'heading', 'cta' => []])

@php
    $errorKey = 'content.'.$name;
    $inputName = 'content['.str_replace('.', '][', $name).']';
    $type = old($errorKey.'.type', $cta['type'] ?? 'whatsapp');
    $target = old($errorKey.'.target', $cta['target'] ?? '');

    $pages = config('cms.pages');
    $routes = collect($pages)->mapWithKeys(fn ($page) => [$page['route_name'] => $page['name']])->all();
    $anchors = collect($pages)->flatMap(fn ($page) => collect($page['sections'])->mapWithKeys(
        fn ($section, $key) => ["{$page['route_name']}#{$key}" => "{$page['name']}: {$section['name']}"],
    ))->all();
@endphp

<fieldset class="ca-admin-cms-group" data-cta-fields>
    <legend class="ca-admin-cms-group__legend">{{ $heading }}</legend>

    <x-admin::cms.text-field :name="$name.'.label'" label="Label tombol" :value="$cta['label'] ?? null" :max="60" helper="Kosongkan untuk menyembunyikan tombol." />

    <x-admin::form.field :name="$errorKey.'.type'" label="Jenis tombol">
        <x-admin::form.select
            :name="$inputName.'[type]'" :error-key="$errorKey.'.type'" :selected="$type" data-cta-type
            :options="['whatsapp' => 'WhatsApp', 'route' => 'Halaman website', 'anchor' => 'Bagian pada halaman', 'url' => 'Alamat URL lain']"
        />
    </x-admin::form.field>

    <div data-cta-group="route" @if ($type !== 'route') hidden @endif>
        <x-admin::form.field :name="$errorKey.'.target'" label="Halaman tujuan" helper="Tombol ke halaman yang belum tayang otomatis disembunyikan.">
            <x-admin::form.select :name="$inputName.'[target]'" :id="$errorKey.'.target-route'" :error-key="$errorKey.'.target'" :options="$routes" :selected="$target" :disabled="$type !== 'route'" />
        </x-admin::form.field>
    </div>

    <div data-cta-group="anchor" @if ($type !== 'anchor') hidden @endif>
        <x-admin::form.field :name="$errorKey.'.target'" label="Bagian tujuan" helper="Tombol ke halaman yang belum tayang otomatis disembunyikan.">
            <x-admin::form.select :name="$inputName.'[target]'" :id="$errorKey.'.target-anchor'" :error-key="$errorKey.'.target'" :options="$anchors" :selected="$target" :disabled="$type !== 'anchor'" />
        </x-admin::form.field>
    </div>

    <div data-cta-group="url" @if ($type !== 'url') hidden @endif>
        <x-admin::form.field :name="$errorKey.'.target'" label="Alamat URL">
            <x-admin::form.input :name="$inputName.'[target]'" :id="$errorKey.'.target-url'" :error-key="$errorKey.'.target'" type="url" :value="$type === 'url' ? $target : ''" placeholder="https://" :disabled="$type !== 'url'" />
        </x-admin::form.field>
    </div>

    <div data-cta-group="whatsapp" @if ($type !== 'whatsapp') hidden @endif>
        <x-admin::form.field :name="$errorKey.'.audience'" label="Audiens">
            <x-admin::form.select
                :name="$inputName.'[audience]'" :error-key="$errorKey.'.audience'" :selected="$cta['audience'] ?? 'umum'" :disabled="$type !== 'whatsapp'"
                :options="['mitra' => 'Calon Mitra', 'driver' => 'Calon Driver', 'umum' => 'Umum']"
            />
        </x-admin::form.field>

        <x-admin::form.field :name="$errorKey.'.message'" label="Pesan khusus (opsional)" helper="Kosongkan untuk memakai pesan bawaan di Pengaturan Website.">
            <x-admin::form.textarea :name="$inputName.'[message]'" :error-key="$errorKey.'.message'" :value="$cta['message'] ?? null" rows="2" maxlength="500" :disabled="$type !== 'whatsapp'" />
        </x-admin::form.field>
    </div>
</fieldset>
