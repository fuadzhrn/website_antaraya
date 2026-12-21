@extends('admin.layouts.app')

@section('title', $page->name.' — Panel Admin ANTARAYA')
@section('page-title', $page->name)

@section('breadcrumbs')
    <x-admin::breadcrumb :items="[
        ['label' => 'Dashboard', 'route' => route('admin.dashboard')],
        ['label' => 'Semua Halaman', 'route' => route('admin.pages.index')],
        ['label' => $page->name],
    ]" />
@endsection

@section('content')
    <section class="ca-admin-section">
        <p class="ca-admin-section__description">Pilih section yang ingin diubah. Urutan di sini sama dengan urutan di website.</p>

        <x-admin::data-table caption="Section halaman {{ $page->name }}" :empty="$sections->isEmpty()" empty-title="Belum ada section" empty-description="Jalankan php artisan db:seed untuk membuat struktur section.">
            <x-slot:header>
                <tr>
                    <th scope="col">Section</th>
                    <th scope="col">Tampil di website</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="ca-admin-table__action-col">Aksi</th>
                </tr>
            </x-slot:header>

            @foreach ($sections as $section)
                <tr>
                    <td>{{ $section->section_name }}</td>
                    <td>
                        <x-admin::status-badge :variant="$section->is_active ? 'active' : 'neutral'">{{ $section->is_active ? 'Tampil' : 'Disembunyikan' }}</x-admin::status-badge>
                    </td>
                    <td>
                        <x-admin::status-badge :variant="$section->hasDraft() ? 'draft' : 'published'">{{ $section->hasDraft() ? 'Ada draft' : 'Published' }}</x-admin::status-badge>
                    </td>
                    <td class="ca-admin-table__action-col">
                        <div class="ca-admin-table__actions">
                            <x-admin::button :href="route('admin.pages.sections.edit', [$page, $section->section_key])" variant="ghost" size="sm" icon="pencil">Ubah</x-admin::button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-admin::data-table>

        @if ($publicUrl)
            <div><x-admin::button :href="$publicUrl" target="_blank" variant="outline" size="sm" icon="external-link">Lihat halaman publik</x-admin::button></div>
        @endif
    </section>
@endsection
