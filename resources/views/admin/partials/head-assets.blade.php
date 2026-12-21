{{--
    Bagian <head> bersama untuk ketiga layout admin (app, auth, minimal):
    favicon, font self-hosted (dimuat paling awal), lalu token desain yang
    dipakai bersama situs publik. Semua aset lokal memakai asset_v().
--}}
<link rel="icon" href="{{ asset_v('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="512x512" href="{{ asset_v('assets/images/brand/favicon.png') }}">
<link rel="apple-touch-icon" href="{{ asset_v('assets/images/brand/apple-touch-icon.png') }}">

@include('partials.fonts')

<link rel="stylesheet" href="{{ asset_v('assets/css/base/reset.css') }}">
<link rel="stylesheet" href="{{ asset_v('assets/css/base/variables.css') }}">
