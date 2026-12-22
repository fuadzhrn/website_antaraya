{{-- Lihat App\View\Components\WhatsappButton. --}}
@if ($url && $variant === 'floating')
    <a href="{{ $url }}" target="_blank" rel="noopener" data-wa-source="{{ $source }}" data-wa-audience="{{ $audience }}" {{ $attributes->class(['ca-whatsapp-button']) }}>
        <x-brand-icon name="whatsapp" size="24" class="ca-whatsapp-button__icon" />
        <span class="ca-visually-hidden">{{ $slot }}</span>
    </a>
@elseif ($url)
    <a href="{{ $url }}" target="_blank" rel="noopener" data-wa-source="{{ $source }}" data-wa-audience="{{ $audience }}" {{ $attributes->class(['ca-btn', 'ca-btn--'.$variant, 'ca-btn--'.$size]) }}>
        <x-brand-icon name="whatsapp" class="ca-btn__icon" />
        <span class="ca-btn__label">{{ $slot }}</span>
    </a>
@elseif ($showMissingNumberWarning)
    <span class="ca-whatsapp-missing @if ($variant === 'floating') ca-whatsapp-missing--floating @endif" role="note">
        Tombol WhatsApp ({{ $source }}) tidak tampil: nomor WhatsApp kosong atau tidak valid. Isi di Pengaturan Website.
    </span>
@endif
