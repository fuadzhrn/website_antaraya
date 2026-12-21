<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin — ANTARAYA')</title>
    <meta name="robots" content="noindex, nofollow, noarchive">

    {{-- Favicon, font self-hosted, reset + token desain (dipakai bersama publik) --}}
    @include('admin.partials.head-assets')

    <link rel="stylesheet" href="{{ asset_v('assets/admin/css/admin-minimal.css') }}">

    @stack('styles')
</head>
<body class="ca-admin-minimal-body">
    <div class="ca-admin-minimal">
        <header class="ca-admin-minimal__topbar">
            <div class="ca-admin-minimal__brand">
                {{-- Topbar berlatar putih -> logo horizontal --}}
                @if (file_exists(public_path('assets/images/brand/logo-horizontal.png')))
                    <img src="{{ asset_v('assets/images/brand/logo-horizontal.png') }}" alt="ANTARAYA" class="ca-admin-minimal__brand-logo">
                @else
                    <span class="ca-admin-minimal__brand-fallback">ANTARAYA</span>
                @endif
                <span class="ca-admin-minimal__brand-suffix">Panel Admin</span>
            </div>

            <span class="ca-admin-minimal__badge">
                <x-icon name="shield-check" />
                Admin Terautentikasi
            </span>
        </header>

        <main class="ca-admin-minimal__main">
            @if (session('status'))
                <div class="ca-admin-minimal__flash" role="status">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
