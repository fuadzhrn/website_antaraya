@php
    // Nilai warna dibaca langsung dari variables.css (satu-satunya sumber),
    // jadi halaman ini tidak pernah menyimpan hex sendiri.
    $tokenSource = (string) file_get_contents(public_path('assets/css/base/variables.css'));

    preg_match_all('/^\s*--(ca-[a-z0-9-]+):\s*(#[0-9A-Fa-f]{6});\s*(?:\/\*\s*(.*?)\s*\*\/)?/m', $tokenSource, $paletteMatches, PREG_SET_ORDER);
    preg_match_all('/^\s*--(ca-(?:color-[a-z0-9-]+|bg-alt)):\s*var\(--(ca-[a-z0-9-]+)\);/m', $tokenSource, $roleMatches, PREG_SET_ORDER);

    $palette = array_map(fn ($m) => ['token' => $m[1], 'value' => strtoupper($m[2]), 'usage' => $m[3] ?? ''], $paletteMatches);
    $roles = array_map(fn ($m) => ['token' => $m[1], 'refers' => $m[2]], $roleMatches);
@endphp

<section id="colors" class="ca-section ca-styleguide-section">
    <div class="ca-container">
        <x-section-heading
            tag="h1"
            eyebrow="Styleguide · khusus lokal"
            title="Identitas visual ANTARAYA"
            description="Token warna, tipografi, tombol, ikon, form, dan logo sesuai CLAUDE.md bagian 4. Semua nilai diambil dari public/assets/css/base/variables.css."
        />

        <h2 class="ca-styleguide-section__title ca-card-title">Palet resmi</h2>
        <ul class="ca-swatch-grid ca-list-reset">
            @foreach ($palette as $color)
                <li class="ca-swatch">
                    <span class="ca-swatch__chip" style="background-color: var(--{{ $color['token'] }});"></span>
                    <span class="ca-swatch__token">--{{ $color['token'] }}</span>
                    <span class="ca-swatch__value">{{ $color['value'] }}</span>
                    @if ($color['usage'])
                        <span class="ca-swatch__usage">{{ $color['usage'] }}</span>
                    @endif
                </li>
            @endforeach
        </ul>

        <h2 class="ca-styleguide-section__title ca-card-title">Token peran</h2>
        <ul class="ca-swatch-grid ca-swatch-grid--compact ca-list-reset">
            @foreach ($roles as $role)
                <li class="ca-swatch">
                    <span class="ca-swatch__chip" style="background-color: var(--{{ $role['token'] }});"></span>
                    <span class="ca-swatch__token">--{{ $role['token'] }}</span>
                    <span class="ca-swatch__usage">= --{{ $role['refers'] }}</span>
                </li>
            @endforeach
        </ul>

        <div class="ca-contrast-note">
            <x-icon name="info" />
            <p class="ca-body-sm">
                Aturan kontras: teks putih tidak boleh di atas orange-500; teks oranye kecil di latar putih memakai
                orange-700, teks oranye besar (&ge; 24px tebal) memakai orange-600; orange-500 boleh di atas navy-900.
            </p>
        </div>
    </div>
</section>
