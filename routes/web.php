<?php

use App\Http\Controllers\Website\PageController;
use App\Http\Controllers\Website\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'show'])->defaults('slug', 'home')->name('home');

Route::get('/skema-simulasi', [PageController::class, 'show'])->defaults('slug', 'schemes')->name('schemes');

Route::get('/pilihan-armada', [PageController::class, 'show'])->defaults('slug', 'fleet')->name('fleet');

Route::get('/cara-kerja', [PageController::class, 'show'])->defaults('slug', 'how-it-works')->name('how-it-works');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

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
