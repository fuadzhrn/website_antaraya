@extends('layouts.app')

@section('body-class', 'ca-page ca-page--fleet')

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/fleet/page-header.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/fleet/classes.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/fleet/why-electric-fleet.css') }}">
@endpush

@section('content')
    @include('pages.fleet.sections.page-header', ['data' => $sections['page-header']])
    @include('pages.fleet.sections.classes', ['data' => $sections['classes']])
    <x-sections.disclaimer :data="$sections['visual-disclaimer']" id="visual-disclaimer" />
    @include('pages.fleet.sections.why-electric-fleet', ['data' => $sections['why-electric-fleet']])
    <x-sections.closing-cta :data="$sections['closing-cta']" page="fleet" />
@endsection
