<?php

use App\Http\Controllers\Public\ContactFormController;
use App\Http\Controllers\Website\PageController;
use App\Http\Controllers\Website\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::post('/konsultasi', [ContactFormController::class, 'store'])
    ->middleware('throttle:contact-form')
    ->name('consultation.store');

// Styleguide identitas visual — HANYA terdaftar di lingkungan lokal
// (tidak pernah ada di staging/production, tidak masuk sitemap).
if (app()->environment('local')) {
    Route::view('/_styleguide', 'pages.styleguide.index', [
        'seo' => [
            'title' => 'Styleguide — ANTARAYA',
            'robots' => 'noindex,nofollow',
        ],
    ])->name('styleguide');
}
