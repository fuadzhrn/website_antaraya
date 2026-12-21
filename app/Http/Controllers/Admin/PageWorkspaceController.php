<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CmsPages;
use Illuminate\View\View;

class PageWorkspaceController extends Controller
{
    /**
     * List every page in config('cms.pages') — the same single source the
     * seeder, SEO, and the sitemap read. Pages that are not built yet are
     * listed without an editor link.
     */
    public function index(): View
    {
        $pages = [];

        foreach (config('cms.pages', []) as $slug => $pageData) {
            $pages[$slug] = [
                'title' => $pageData['name'],
                'public_url' => CmsPages::publicUrl($slug),
                'section_count' => count($pageData['sections']),
                'editor_url' => CmsPages::isBuilt($slug) ? route('admin.pages.show', $slug) : null,
            ];
        }

        return view('admin.pages.index', ['pages' => $pages]);
    }
}
