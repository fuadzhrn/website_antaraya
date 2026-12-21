@extends('layouts.app')

@section('body-class', 'ca-page ca-page--privacy')

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/css/components/long-text.css') }}">
@endpush

@section('content')
    @include('pages.privacy.sections.content', ['data' => $sections['content']])
@endsection
