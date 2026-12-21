@extends('admin.layouts.app')

@section('title', 'Konten Website — Panel Admin ANTARAYA')
@section('page-title', 'Konten Website')

@section('breadcrumbs')
    <x-admin::breadcrumb :items="[
        ['label' => 'Dashboard', 'route' => route('admin.dashboard')],
        ['label' => 'Konten Website'],
    ]" />
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/admin/css/admin-pages.css') }}">
@endpush

@section('content')
    <section class="ca-admin-section">
        <p class="ca-admin-section__description">
            Kelola isi setiap halaman ANTARAYA melalui section yang terstruktur.
        </p>

        <x-admin::data-table caption="Daftar halaman website ANTARAYA yang dikelola">
            <x-slot:header>
                <tr>
                    <th scope="col">Nama Halaman</th>
                    <th scope="col">Route Publik</th>
                    <th scope="col">Jumlah Section</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="ca-admin-table__action-col">Aksi</th>
                </tr>
            </x-slot:header>

            @foreach ($pages as $key => $page)
                <tr>
                    <td>{{ $page['title'] }}</td>
                    <td>@if ($page['public_url'])<code>{{ $page['public_url'] }}</code>@else Belum tayang @endif</td>
                    <td>{{ $page['section_count'] }} section</td>
                    <td>
                        @if ($page['editor_url'])
                            <x-admin::status-badge variant="active">Terhubung ke CMS</x-admin::status-badge>
                        @else
                            <x-admin::status-badge variant="draft">Editor belum tersedia</x-admin::status-badge>
                        @endif
                    </td>
                    <td class="ca-admin-table__action-col">
                        <div class="ca-admin-table__actions">
                            @if ($page['editor_url'])
                                <x-admin::button :href="$page['editor_url']" variant="ghost" size="sm" icon="arrow-right">
                                    Buka Editor
                                </x-admin::button>
                            @endif
                            @if ($page['public_url'])
                                <x-admin::button :href="$page['public_url']" target="_blank" variant="outline" size="sm" icon="external-link">
                                    Lihat Halaman Publik
                                </x-admin::button>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-admin::data-table>
    </section>
@endsection
