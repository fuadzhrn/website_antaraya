<nav class="ca-navigation" aria-label="Navigasi utama">
    <ul class="ca-navigation__list ca-list-reset">
        <li class="ca-navigation__item">
            <a
                href="{{ route('home') }}"
                class="ca-navigation__link ca-nav-text {{ request()->routeIs('home') ? 'ca-navigation__link--active' : '' }}"
                @if (request()->routeIs('home')) aria-current="page" @endif
            >Beranda</a>
        </li>
    </ul>
</nav>
