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
