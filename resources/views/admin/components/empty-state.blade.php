@props([
    'icon' => 'inbox',
    'title' => 'Belum Ada Data',
    'description' => null,
])

<div class="ca-admin-empty-state">
    <x-icon :name="$icon" size="24" class="ca-admin-empty-state__icon" />
    <p class="ca-admin-empty-state__title">{{ $title }}</p>
    @if ($description)
        <p class="ca-admin-empty-state__description">{{ $description }}</p>
    @endif
    @isset($action)
        <div class="ca-admin-empty-state__action">
            {{ $action }}
        </div>
    @endisset
</div>
