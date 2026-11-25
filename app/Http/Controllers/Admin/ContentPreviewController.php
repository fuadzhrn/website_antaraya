<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Website\PageController;
use App\Models\Page;
use App\Services\PageSeoService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ContentPreviewController extends Controller
{
    /**
     * Whitelist of the only slugs Preview ever renders, mapped to their
     * Blade view — never derived from the URL beyond this fixed map,
     * never used to build a Blade path from raw input. Each ANTARAYA page
     * adds its own entry (and its data builder) when it is built.
     *
     * @var array<string, string>
     */
    private const PREVIEW_VIEWS = [
        'home' => 'pages.home.index',
    ];

    /**
     * Renders one page using Draft-or-Published content (see
     * ContentService's 'preview' mode) behind a temporary signed URL. The
     * `signed` middleware (route definition) + auth/admin/active
     * middleware (route group) both already ran before this method is
     * reached — this method only picks which page to render and forces
     * no-store/noindex on the response.
     */
    public function show(Page $page, PageController $pageController, PageSeoService $seoService): Response
    {
        $view = self::PREVIEW_VIEWS[$page->slug] ?? null;

        if ($view === null) {
            throw new NotFoundHttpException();
        }

        $editorRoute = 'admin.pages.'.$page->slug;

        $previewData = [
            'previewMode' => true,
            'previewEditorUrl' => Route::has($editorRoute) ? route($editorRoute) : route('admin.pages.index'),
            'previewPublishedUrl' => route($page->route_name),
            // Shown only in the preview banner (never to public visitors) —
            // what SEO would become Published if the admin hits Publish
            // SEO right now. Null when there is no SEO Draft to show.
            'previewSeoTarget' => $page->hasSeoDraft() ? $page->editorSeoData() : null,
            'seo' => $pageController->seoFor($page->slug, $seoService, 'preview'),
        ];

        return response()
            ->view($view, $previewData)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, private')
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }
}
