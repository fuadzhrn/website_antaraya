<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin — ANTARAYA')</title>
    <meta name="robots" content="noindex, nofollow, noarchive">

    {{-- Favicon, font self-hosted, reset + token desain (dipakai bersama publik) --}}
    @include('admin.partials.head-assets')

    <link rel="stylesheet" href="{{ asset_v('assets/admin/css/admin-base.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/admin/css/admin-layout.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/admin/css/admin-sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/admin/css/admin-topbar.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/admin/css/admin-components.css') }}">

    @stack('styles')
</head>
<body class="ca-admin">
    <a href="#admin-main-content" class="ca-admin-skip-link">Lewati ke konten utama</a>

    <div class="ca-admin-shell">
        <aside id="admin-sidebar" class="ca-admin-sidebar">
            @include('admin.partials.sidebar')
        </aside>

        <div class="ca-admin-workspace">
            <header class="ca-admin-topbar">
                @include('admin.partials.topbar')
            </header>

            <main id="admin-main-content" class="ca-admin-main">
                <x-admin::flash-message />

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset_v('assets/admin/js/admin-shell.js') }}" defer></script>

    @stack('scripts')
</body>
</html>
