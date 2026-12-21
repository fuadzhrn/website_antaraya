<nav class="ca-navigation" aria-label="Navigasi utama">
    <ul class="ca-navigation__list ca-list-reset">
        @foreach (\App\Support\PublicNavigation::items('main') as $item)
            <li class="ca-navigation__item">
                <a
                    href="{{ $item['url'] }}"
                    class="ca-navigation__link ca-nav-text {{ $item['is_active'] ? 'ca-navigation__link--active' : '' }}"
                    @if ($item['is_active']) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            </li>
        @endforeach
    </ul>
</nav>
