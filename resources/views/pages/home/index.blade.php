@extends('layouts.app')

@section('body-class', 'ca-page ca-page--home')

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/home/hero.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/home/key-figures.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/home/advantages.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/home/why-electric.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/home/partnership-summary.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/home/ecosystem.css') }}">
@endpush

@section('content')
    @include('pages.home.sections.hero', ['data' => $sections['hero']])
    @include('pages.home.sections.key-figures', ['data' => $sections['key-figures']])
    @include('pages.home.sections.advantages', ['data' => $sections['advantages']])
    @include('pages.home.sections.why-electric', ['data' => $sections['why-electric']])
    @include('pages.home.sections.partnership-summary', ['data' => $sections['partnership-summary']])
    @include('pages.home.sections.ecosystem', ['data' => $sections['ecosystem']])
    <x-sections.closing-cta :data="$sections['closing-cta']" page="home" />
@endsection
