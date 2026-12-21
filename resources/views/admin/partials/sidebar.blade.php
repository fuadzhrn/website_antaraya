@php
    $user = auth()->user();
@endphp

<div class="ca-admin-sidebar__brand">
    <a href="{{ route('admin.dashboard') }}" class="ca-admin-sidebar__brand-link">
        {{-- Sidebar berlatar navy -> logo versi latar gelap --}}
        @if (file_exists(public_path('assets/images/brand/logo-on-dark.png')))
            <img src="{{ asset_v('assets/images/brand/logo-on-dark.png') }}" alt="ANTARAYA" class="ca-admin-sidebar__brand-logo">
        @else
            <span class="ca-admin-sidebar__brand-fallback">ANTARAYA</span>
        @endif
        <span class="ca-admin-sidebar__brand-mark" aria-hidden="true">A</span>
    </a>
    <span class="ca-admin-sidebar__brand-label">CMS Administrator</span>
</div>

<nav class="ca-admin-sidebar__nav" aria-label="Navigasi administrator">
    <p class="ca-admin-sidebar__group-label">Utama</p>
    <ul class="ca-admin-sidebar__menu">
        <li>
            <a
                href="{{ route('admin.dashboard') }}"
                class="ca-admin-sidebar__link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}"
                @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                title="Dashboard"
            >
                <x-icon name="layout-dashboard" class="ca-admin-sidebar__link-icon" />
                <span class="ca-admin-sidebar__link-label">Dashboard</span>
            </a>
        </li>
    </ul>

    <p class="ca-admin-sidebar__group-label {{ request()->routeIs('admin.pages.*') ? 'is-active' : '' }}">Konten Website</p>
    <ul class="ca-admin-sidebar__menu">
        @php
            $contentPages = [
                ['route' => 'admin.pages.index', 'label' => 'Semua Halaman', 'icon' => 'panels-top-left'],
            ];
        @endphp
        @foreach ($contentPages as $item)
            <li>
                <a
                    href="{{ route($item['route']) }}"
                    class="ca-admin-sidebar__link {{ request()->routeIs($item['route']) ? 'is-active' : '' }}"
                    @if (request()->routeIs($item['route'])) aria-current="page" @endif
                    title="{{ $item['label'] }}"
                >
                    <x-icon :name="$item['icon']" class="ca-admin-sidebar__link-icon" />
                    <span class="ca-admin-sidebar__link-label">{{ $item['label'] }}</span>
                </a>
            </li>
        @endforeach
    </ul>

    <p class="ca-admin-sidebar__group-label">Pengelolaan</p>
    <ul class="ca-admin-sidebar__menu">
        @php
            $managementItems = [
                ['route' => 'admin.media.index', 'label' => 'Media Library', 'icon' => 'images'],
                ['route' => 'admin.seo.index', 'label' => 'SEO', 'icon' => 'search-check'],
                ['route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'label' => 'Pesan Masuk', 'icon' => 'inbox'],
                ['route' => 'admin.settings.index', 'label' => 'Pengaturan Website', 'icon' => 'settings'],
            ];
        @endphp
        @foreach ($managementItems as $item)
            @php $isCurrent = request()->routeIs($item['match'] ?? $item['route']); @endphp
            <li>
                <a
                    href="{{ route($item['route']) }}"
                    class="ca-admin-sidebar__link {{ $isCurrent ? 'is-active' : '' }}"
                    @if ($isCurrent) aria-current="page" @endif
                    title="{{ $item['label'] }}"
                >
                    <x-icon :name="$item['icon']" class="ca-admin-sidebar__link-icon" />
                    <span class="ca-admin-sidebar__link-label">{{ $item['label'] }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>

<div class="ca-admin-sidebar__account">
    <div class="ca-admin-sidebar__user">
        <span class="ca-admin-sidebar__user-name">{{ $user->name }}</span>
        <span class="ca-admin-sidebar__user-email">{{ $user->username ?? $user->email }}</span>
    </div>

    <ul class="ca-admin-sidebar__menu">
        <li>
            <a
                href="{{ route('admin.profile.edit') }}"
                class="ca-admin-sidebar__link {{ request()->routeIs('admin.profile.*') ? 'is-active' : '' }}"
                @if (request()->routeIs('admin.profile.*')) aria-current="page" @endif
                title="Profil Admin"
            >
                <x-icon name="circle-user-round" class="ca-admin-sidebar__link-icon" />
                <span class="ca-admin-sidebar__link-label">Profil Admin</span>
            </a>
        </li>
        <li>
            <form method="POST" action="{{ route('admin.logout') }}" class="ca-admin-sidebar__logout-form">
                @csrf
                <button type="submit" class="ca-admin-sidebar__link ca-admin-sidebar__link--button" title="Keluar">
                    <x-icon name="log-out" class="ca-admin-sidebar__link-icon" />
                    <span class="ca-admin-sidebar__link-label">Keluar</span>
                </button>
            </form>
        </li>
    </ul>
</div>
