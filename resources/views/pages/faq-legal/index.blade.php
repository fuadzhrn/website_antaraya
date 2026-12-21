@extends('layouts.app')

@section('body-class', 'ca-page ca-page--faq-legal')

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/faq-legal/page-header.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/faq-legal/faq.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/faq-legal/legal-documents.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('assets/js/global/faq-accordion.js') }}" defer></script>
@endpush

@section('content')
    @include('pages.faq-legal.sections.page-header', ['data' => $sections['page-header']])
    @include('pages.faq-legal.sections.faq', ['data' => $sections['faq']])
    @include('pages.faq-legal.sections.legal-documents', ['data' => $sections['legal-documents']])
    <x-sections.disclaimer :data="$sections['general-disclaimer']" id="general-disclaimer" />
@endsection
