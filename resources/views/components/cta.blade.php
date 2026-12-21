{{--
    Tombol dari CTA CMS yang sudah di-resolve presenter (CmsLinkService).
    Null = tidak merender apa pun. Tipe WhatsApp memakai <x-whatsapp-button>
    sehingga data-wa-source dan ikonnya selalu ada.
--}}
@props(['cta' => null, 'source', 'variant' => 'primary', 'size' => 'md', 'icon' => null, 'iconPosition' => 'right'])

@if ($cta)
    @if ($cta['type'] === 'whatsapp')
        <x-whatsapp-button :audience="$cta['audience']" :message="$cta['message']" :source="$source" :variant="$variant" :size="$size" {{ $attributes }}>{{ $cta['label'] }}</x-whatsapp-button>
    @else
        <x-button :href="$cta['url']" :target="$cta['target'] === '_blank' ? '_blank' : null" :variant="$variant" :size="$size" :icon="$icon" :icon-position="$iconPosition" {{ $attributes }}>{{ $cta['label'] }}</x-button>
    @endif
@endif
