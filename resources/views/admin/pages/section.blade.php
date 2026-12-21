@extends('admin.layouts.app')

@section('title', $section->section_name.' — '.$page->name.' — Panel Admin ANTARAYA')
@section('page-title', $section->section_name)

@section('breadcrumbs')
    <x-admin::breadcrumb :items="[
        ['label' => 'Semua Halaman', 'route' => route('admin.pages.index')],
        ['label' => $page->name, 'route' => route('admin.pages.show', $page)],
        ['label' => $section->section_name],
    ]" />
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/admin/css/admin-content-workflow.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/admin/css/admin-section-editor.css') }}">
@endpush

@section('content')
    <div class="ca-admin-section-editor ca-admin-home-panel">
        <x-admin::cms.workflow-status :section="$section" />

        @if ($errors->any())
            <p class="ca-admin-section-editor__errors" role="alert">Draft belum tersimpan. Ada {{ $errors->count() }} isian yang perlu diperbaiki.</p>
        @endif

        <x-admin::cms.placeholder-help :placeholders="$placeholders" />

        <form method="POST" action="{{ route('admin.pages.sections.update', [$page, $sectionKey]) }}" class="ca-admin-home-form" data-section-form novalidate>
            @csrf
            @method('PATCH')

            <x-admin::cms.section-status :checked="$section->editorIsActive()" />

            <div class="ca-admin-section-editor__fields">
                @include($formView)
            </div>

            <x-admin::button type="submit" variant="primary" icon="save">Simpan draft</x-admin::button>
            <span class="ca-admin-section-editor__dirty" data-section-dirty hidden>Ada perubahan yang belum disimpan.</span>
        </form>

        <x-admin::cms.section-action-bar :page="$page" :section-key="$sectionKey" :has-draft="$section->hasDraft()" />
    </div>
@endsection

@push('scripts')
    <script src="{{ asset_v('assets/admin/js/media-picker.js') }}" defer></script>
    <script src="{{ asset_v('assets/admin/js/admin-section-editor.js') }}" defer></script>
    <script src="{{ asset_v('assets/admin/js/admin-content-workflow.js') }}" defer></script>
@endpush
