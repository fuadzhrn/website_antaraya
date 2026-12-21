<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\PasswordController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\ContentPreviewController;
use App\Http\Controllers\Admin\ContentRevisionController;
use App\Http\Controllers\Admin\ContentWorkflowController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PageWorkspaceController;
use App\Http\Controllers\Admin\PartnershipSettingController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SeoWorkflowController;
use App\Http\Controllers\Admin\SiteSettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware('admin.security-headers')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'create'])->name('admin.login');
        Route::post('login', [LoginController::class, 'store'])->name('admin.login.attempt');
    });

    Route::middleware(['auth', 'admin.role', 'admin.active'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::post('logout', [LoginController::class, 'destroy'])->name('admin.logout');

        Route::get('profile', [ProfileController::class, 'edit'])->name('admin.profile.edit');
        Route::patch('profile', [ProfileController::class, 'update'])->name('admin.profile.update');
        Route::put('profile/password', [PasswordController::class, 'update'])->name('admin.password.update');

        Route::get('pages', [PageWorkspaceController::class, 'index'])->name('admin.pages.index');

        // Draft/Preview/Publish/Revision workflow — {page:slug} is a real
        // (unambiguous) Eloquent binding; {sectionKey} stays a plain string
        // resolved manually inside each controller via
        // $page->sections()->where('section_key', ...), exactly like every
        // section-update route above, so a section can never be looked up
        // outside its own page (no IDOR via implicit-binding mismatches).
        Route::patch('pages/{page:slug}/sections/{sectionKey}/publish', [ContentWorkflowController::class, 'publish'])
            ->name('admin.content.publish');
        Route::delete('pages/{page:slug}/sections/{sectionKey}/draft', [ContentWorkflowController::class, 'discardDraft'])
            ->name('admin.content.draft.discard');
        Route::get('pages/{page:slug}/sections/{sectionKey}/revisions', [ContentRevisionController::class, 'index'])
            ->name('admin.content.revisions.index');
        Route::post('pages/{page:slug}/sections/{sectionKey}/revisions/{contentRevision}/restore', [ContentRevisionController::class, 'restore'])
            ->name('admin.content.revisions.restore');

        Route::get('preview/{page:slug}', [ContentPreviewController::class, 'show'])
            ->middleware('signed')
            ->name('admin.preview.page');

        Route::get('media', [MediaController::class, 'index'])->name('admin.media.index');
        Route::get('media/create', [MediaController::class, 'create'])->name('admin.media.create');
        Route::post('media', [MediaController::class, 'store'])->name('admin.media.store');
        Route::get('media/{media}/edit', [MediaController::class, 'edit'])->name('admin.media.edit');
        Route::patch('media/{media}', [MediaController::class, 'update'])->name('admin.media.update');
        Route::put('media/{media}/replace', [MediaController::class, 'replace'])->name('admin.media.replace');
        Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('admin.media.destroy');

        // SEO per halaman — dibatasi ke 5 slug CMS yang terkunci; {page:slug}
        // adalah binding Eloquent asli (bukan wildcard bebas), diperkuat lagi
        // dengan whereIn agar sebuah slug tak terduga tidak pernah lolos ke
        // controller sama sekali.
        Route::get('seo', [SeoController::class, 'index'])->name('admin.seo.index');
        Route::get('seo/{page:slug}', [SeoController::class, 'edit'])
            ->whereIn('page', array_keys(config('cms.pages')))
            ->name('admin.seo.edit');
        Route::patch('seo/{page:slug}/draft', [SeoWorkflowController::class, 'saveDraft'])
            ->whereIn('page', array_keys(config('cms.pages')))
            ->name('admin.seo.draft.update');
        Route::patch('seo/{page:slug}/publish', [SeoWorkflowController::class, 'publish'])
            ->whereIn('page', array_keys(config('cms.pages')))
            ->name('admin.seo.publish');
        Route::delete('seo/{page:slug}/draft', [SeoWorkflowController::class, 'discardDraft'])
            ->whereIn('page', array_keys(config('cms.pages')))
            ->name('admin.seo.draft.discard');

        Route::get('messages', [ContactMessageController::class, 'index'])->name('admin.messages.index');
        Route::get('messages/{contactMessage}', [ContactMessageController::class, 'show'])->name('admin.messages.show');
        Route::patch('messages/{contactMessage}/status', [ContactMessageController::class, 'updateStatus'])->name('admin.messages.status.update');
        Route::delete('messages/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('admin.messages.destroy');

        Route::get('settings', [SiteSettingController::class, 'index'])->name('admin.settings.index');
        Route::patch('settings', [SiteSettingController::class, 'update'])->name('admin.settings.update');

        // Variabel kemitraan: draft -> publish (grup settings lain langsung tersimpan).
        Route::patch('settings/partnership/draft', [PartnershipSettingController::class, 'saveDraft'])->name('admin.settings.partnership.draft');
        Route::delete('settings/partnership/draft', [PartnershipSettingController::class, 'discardDraft'])->name('admin.settings.partnership.discard');
        Route::patch('settings/partnership/publish', [PartnershipSettingController::class, 'publish'])->name('admin.settings.partnership.publish');
    });
});
