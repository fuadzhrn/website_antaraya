@extends('layouts.app')

@section('body-class', 'ca-page ca-page--how-it-works')

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/how-it-works/page-header.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/how-it-works/partnership-steps.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/how-it-works/service-coverage.css') }}">
@endpush

@section('content')
    @include('pages.how-it-works.sections.page-header', ['data' => $sections['page-header']])
    @include('pages.how-it-works.sections.partnership-steps', ['data' => $sections['partnership-steps']])
    @include('pages.how-it-works.sections.service-coverage', ['data' => $sections['service-coverage']])
    <x-sections.closing-cta :data="$sections['closing-cta']" page="how-it-works" />
@endsection
