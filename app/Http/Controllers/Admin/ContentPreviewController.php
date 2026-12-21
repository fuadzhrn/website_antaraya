<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Website\PageController;
use App\Models\Page;
use App\Support\CmsPages;
use Illuminate\Http\Response;

class ContentPreviewController extends Controller
{
    /**
     * Renders one page using Draft-or-Published content behind a temporary
     * signed URL. The `signed` middleware (route definition) + auth/admin/
     * active middleware (route group) already ran before this method. Only
     * pages that are built (CmsPages) can be previewed, so the view name is
     * never derived from unvalidated input.
     */
    public function show(Page $page, PageController $pages): Response
    {
        abort_unless(CmsPages::isBuilt($page->slug), 404);

        return response()
            ->view("pages.{$page->slug}.index", [
                ...$pages->viewData($page->slug, 'preview'),
                'previewMode' => true,
                'previewEditorUrl' => route('admin.pages.show', $page),
                'previewPublishedUrl' => CmsPages::publicUrl($page->slug),
                // Shown only in the preview banner (never to public visitors).
                'previewSeoTarget' => $page->hasSeoDraft() ? $page->editorSeoData() : null,
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, private')
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }
}
