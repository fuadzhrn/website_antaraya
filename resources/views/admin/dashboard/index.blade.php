@extends('admin.layouts.app')

@section('title', 'Dashboard — Panel Admin ANTARAYA')
@section('page-title', 'Dashboard')

@section('breadcrumbs')
    <x-admin::breadcrumb :items="[['label' => 'Dashboard']]" />
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/admin/css/admin-dashboard.css') }}">
@endpush

@section('content')
    {{-- SECTION 1 — WELCOME PANEL --}}
    <section class="ca-admin-welcome ca-on-dark">
        <div class="ca-admin-welcome__main">
            <h2 class="ca-admin-welcome__title">Selamat Datang, {{ auth()->user()->name }}</h2>
            <p class="ca-admin-welcome__description">
                Gunakan panel ini untuk mengelola konten website ANTARAYA secara terstruktur
                tanpa mengubah fondasi desain publik.
            </p>

            <div class="ca-admin-welcome__meta">
                <span class="ca-admin-welcome__meta-item">
                    <x-icon name="shield-check" />
                    Role: Administrator
                </span>
                <span class="ca-admin-welcome__meta-item">
                    <x-icon name="circle-check" />
                    Autentikasi Aktif
                </span>
                @if (auth()->user()->last_login_at)
                    <span class="ca-admin-welcome__meta-item">
                        <x-icon name="clock" />
                        Login terakhir: {{ auth()->user()->last_login_at->translatedFormat('d F Y, H:i') }} WIB
                    </span>
                @endif
            </div>
        </div>

        <div class="ca-admin-welcome__actions">
            <x-admin::button :href="route('admin.profile.edit')" variant="primary" icon="circle-user-round">
                Edit Profil
            </x-admin::button>
            <x-admin::button :href="route('home')" target="_blank" variant="outline" icon="external-link">
                Lihat Website
            </x-admin::button>
        </div>
    </section>

    {{-- SECTION 2 — QUICK ACCESS --}}
    <section class="ca-admin-section">
        <h2 class="ca-admin-section__title">Akses Konten Website</h2>

        <div class="ca-admin-quick-access">
            @foreach ($quickAccessPages as $item)
                <div class="ca-admin-quick-access__item">
                    <div class="ca-admin-quick-access__info">
                        <p class="ca-admin-quick-access__title">{{ $item['title'] }}</p>
                        <p class="ca-admin-quick-access__description">{{ $item['description'] }}</p>
                    </div>

                    <x-admin::status-badge variant="active">Terhubung ke CMS</x-admin::status-badge>

                    <x-admin::button :href="$item['url']" variant="ghost" size="sm" icon="arrow-right">
                        Buka Editor
                    </x-admin::button>
                </div>
            @endforeach

            <div class="ca-admin-quick-access__item">
                <div class="ca-admin-quick-access__info">
                    <p class="ca-admin-quick-access__title">Angka kemitraan &amp; simulasi</p>
                    <p class="ca-admin-quick-access__description">
                        Biaya, DP, kuota, setoran, dan bagi hasil. Disimpan sebagai draft sebelum dipublikasikan.
                    </p>
                </div>

                <x-admin::button :href="route('admin.settings.index').'#partnership'" variant="ghost" size="sm" icon="arrow-right">
                    Buka Pengaturan
                </x-admin::button>
            </div>
        </div>
    </section>

    {{-- SECTION 3 — PERLU DIPUBLISH --}}
    <section class="ca-admin-section">
        <h2 class="ca-admin-section__title">Perlu Dipublish</h2>

        <ul class="ca-admin-status-list">
            <li class="ca-admin-status-list__item">
                <span>Section dengan draft belum dipublish</span>
                <x-admin::status-badge :variant="count($draftSections) > 0 ? 'draft' : 'active'">{{ count($draftSections) }} section</x-admin::status-badge>
            </li>
            @foreach ($draftSections as $draft)
                <li class="ca-admin-status-list__item ca-admin-status-list__item--sub">
                    <a href="{{ $draft['url'] }}">{{ $draft['label'] }} — {{ $draft['page'] }}</a>
                    @if ($draft['updated_at'])
                        <span class="ca-admin-status-list__meta">{{ $draft['updated_at']->translatedFormat('d M Y, H:i') }}</span>
                    @endif
                </li>
            @endforeach
            <li class="ca-admin-status-list__item">
                <a href="{{ route('admin.settings.index') }}#partnership">Angka kemitraan (draft belum dipublish)</a>
                <x-admin::status-badge :variant="$partnershipDraftCount > 0 ? 'draft' : 'active'">{{ $partnershipDraftCount }} angka</x-admin::status-badge>
            </li>
            @if ($draftSeoCount > 0)
                <li class="ca-admin-status-list__item">
                    <a href="{{ route('admin.seo.index') }}">SEO halaman (draft belum dipublish)</a>
                    <x-admin::status-badge variant="draft">{{ $draftSeoCount }} halaman</x-admin::status-badge>
                </li>
            @endif
        </ul>
    </section>

    {{-- SECTION 4 — AKTIVITAS TERAKHIR --}}
    <section class="ca-admin-section">
        <h2 class="ca-admin-section__title">Aktivitas Terakhir</h2>

        @if ($recentActivities->isEmpty())
            <p class="ca-admin-section__description">Belum ada aktivitas tercatat.</p>
        @else
            <ul class="ca-admin-status-list">
                @foreach ($recentActivities as $activity)
                    <li class="ca-admin-status-list__item">
                        <span>{{ $activity->description() }}</span>
                        <span class="ca-admin-status-list__meta">
                            {{ $activity->causer?->name ?? 'Sistem' }} · {{ $activity->created_at?->translatedFormat('d M Y, H:i') }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
