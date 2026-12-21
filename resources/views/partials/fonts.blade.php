{{--
    Font self-hosted (CLAUDE.md bagian 4) — dipakai layout publik & ketiga
    layout admin, dimuat paling awal sebelum CSS lain. Preload HANYA untuk
    dua file yang tampil di layar pertama: Montserrat 800 (h1) dan
    Plus Jakarta Sans 400 (teks isi).

    PENGECUALIAN asset_v(): URL preload WAJIB sama persis dengan url() di
    base/fonts.css (tanpa ?v), kalau tidak browser mengunduh font dua kali.
    File font tidak pernah diubah isinya — versi baru = paket @fontsource
    baru lewat `npm run assets:copy`.
--}}
<link rel="preload" href="{{ asset('assets/fonts/montserrat/montserrat-latin-800-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('assets/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset_v('assets/css/base/fonts.css') }}">
