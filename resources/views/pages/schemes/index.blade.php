@extends('layouts.app')

@section('body-class', 'ca-page ca-page--schemes')

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/schemes/page-header.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/schemes/partnership-structure.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/schemes/calculator.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/schemes/driver-earnings.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/schemes/battery-bi-checking.css') }}">
@endpush

@push('scripts')
    <script type="module" src="{{ asset_v('assets/js/pages/schemes/calculator.js') }}"></script>
@endpush

@section('content')
    @include('pages.schemes.sections.page-header', ['data' => $sections['page-header']])
    @include('pages.schemes.sections.calculator', ['data' => $sections['calculator']])
    @include('pages.schemes.sections.partnership-structure', ['data' => $sections['partnership-structure']])
    @include('pages.schemes.sections.driver-earnings', ['data' => $sections['driver-earnings']])
    <x-sections.disclaimer :data="$sections['disclaimer']" />
    @include('pages.schemes.sections.battery-bi-checking', ['data' => $sections['battery-bi-checking']])
    <x-sections.closing-cta :data="$sections['closing-cta']" page="schemes" />
@endsection
