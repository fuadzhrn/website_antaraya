<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class PageWorkspaceController extends Controller
{
    /**
     * List the managed pages straight from config('cms.pages') — the same
     * single source CmsStructureSeeder, SEO, and the sitemap read — so a
     * page added there shows up here without a second hardcoded list.
     */
    public function index(): View
    {
        $pages = [];

        foreach (config('cms.pages', []) as $slug => $pageData) {
            $editorRoute = 'admin.pages.'.$slug;

            $pages[$slug] = [
                'title' => $pageData['name'],
                'route' => $pageData['route_name'],
                'sections' => array_keys($pageData['sections'] ?? []),
                'editor_url' => Route::has($editorRoute) ? route($editorRoute) : null,
            ];
        }

        return view('admin.pages.index', [
            'pages' => $pages,
        ]);
    }
}
