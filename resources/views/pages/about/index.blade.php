@extends('layouts.app')

@section('body-class', 'ca-page ca-page--about')

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/about/page-header.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/about/program-profile.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/about/ecosystem-roles.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/about/vision-pillars.css') }}">
@endpush

@section('content')
    @include('pages.about.sections.page-header', ['data' => $sections['page-header']])
    @include('pages.about.sections.program-profile', ['data' => $sections['program-profile']])
    @include('pages.about.sections.ecosystem-roles', ['data' => $sections['ecosystem-roles']])
    @include('pages.about.sections.vision-pillars', ['data' => $sections['vision-pillars']])
    <x-sections.closing-cta :data="$sections['closing-cta']" page="about" />
@endsection
