@extends('layouts.app')

{{-- Styleguide identitas visual (lokal saja, route `styleguide`).
     Contoh pola "satu section, satu file" (CLAUDE.md 5A): file ini hanya
     berisi @extends, @push CSS, dan @include section berurutan. --}}
@section('body-class', 'ca-page ca-page--styleguide')

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/styleguide/styleguide.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/styleguide/colors.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/styleguide/buttons.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/styleguide/icons.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/styleguide/logos.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/styleguide/partnership.css') }}">
@endpush

@section('content')
    @include('pages.styleguide.sections.colors')
    @include('pages.styleguide.sections.typography')
    @include('pages.styleguide.sections.buttons')
    @include('pages.styleguide.sections.icons')
    @include('pages.styleguide.sections.forms')
    @include('pages.styleguide.sections.logos')
    @include('pages.styleguide.sections.partnership')
@endsection
