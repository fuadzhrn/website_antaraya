<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin — ANTARAYA')</title>
    <meta name="robots" content="noindex, nofollow, noarchive">

    {{-- Favicon, font self-hosted, reset + token desain (dipakai bersama publik) --}}
    @include('admin.partials.head-assets')

    <link rel="stylesheet" href="{{ asset_v('assets/admin/css/admin-auth.css') }}">

    @stack('styles')
</head>
<body class="ca-admin-body">
    @yield('content')

    @stack('scripts')
</body>
</html>
