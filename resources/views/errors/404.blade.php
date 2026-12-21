@php
    $seo = ['title' => 'Halaman tidak ditemukan — ANTARAYA', 'robots' => 'noindex,follow'];
@endphp

@extends('layouts.app')

@section('body-class', 'ca-page ca-page--404')

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/css/pages/errors/404.css') }}">
@endpush

@section('content')
    <section class="ca-section">
        <div class="ca-container ca-not-found">
            <x-illustration
                eager
                :image="[
                    'src' => asset_v('assets/images/errors/404-salah-belok.webp'),
                    'alt' => 'Motor listrik mainan berhenti di persimpangan jalan dengan papan penunjuk arah kosong',
                    'width' => 800,
                    'height' => 800,
                ]"
            />

            <div>
                <p class="ca-eyebrow">Error 404</p>
                <h1>Sepertinya Anda salah belok</h1>
                <p>Halaman yang Anda cari tidak ditemukan. Alamatnya mungkin salah ketik atau halamannya sudah dipindahkan.</p>
                <div class="ca-not-found__actions">
                    <x-button :href="route('home')" variant="primary">Kembali ke Beranda</x-button>
                    <x-whatsapp-button audience="umum" source="errors.404" variant="secondary">Tanya via WhatsApp</x-whatsapp-button>
                </div>
            </div>
        </div>
    </section>
@endsection
