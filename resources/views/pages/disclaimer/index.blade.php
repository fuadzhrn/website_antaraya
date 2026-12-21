@extends('layouts.app')

@section('body-class', 'ca-page ca-page--disclaimer')

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/css/components/long-text.css') }}">
@endpush

@section('content')
    <x-sections.long-text :data="$sections['content']" />
@endsection
