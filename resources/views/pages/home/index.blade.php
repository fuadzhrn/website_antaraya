@extends('layouts.app')

{{-- Placeholder Beranda (Tahap 1). Diganti dengan section ANTARAYA di tahap berikutnya. --}}
@section('body-class', 'ca-page ca-page--home')

@php
    $brandName = $siteSettings['brand.name'] ?? 'ANTARAYA';
    $brandTagline = $siteSettings['brand.tagline'] ?? 'Jalur Mitra Dapat Armada';
@endphp

@section('content')
    <section class="ca-page-shell ca-bg-navy">
        <div class="ca-container ca-page-shell__content">
            <x-section-heading
                tag="h1"
                theme="dark"
                :eyebrow="$brandTagline"
                :title="$brandName.' - Website sedang dibangun'"
                description="Halaman ini adalah placeholder sementara. Informasi program kemitraan akan segera tersedia."
            />
        </div>
    </section>
@endsection
