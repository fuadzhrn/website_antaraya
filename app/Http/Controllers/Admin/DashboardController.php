<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Support\CmsPages;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function index(): View
    {
        return view('admin.dashboard.index', [
            'quickAccessPages' => $this->quickAccessPages(),
            'draftSectionCount' => PageSection::query()->where('workflow_status', PageSection::WORKFLOW_DRAFT)->count(),
            'draftSeoCount' => Page::query()->where('seo_workflow_status', Page::SEO_WORKFLOW_DRAFT)->count(),
        ]);
    }

    /**
     * Pages from config('cms.pages') that already have an admin editor
     * route — pages without one (e.g. the Tahap 1 Beranda placeholder) are
     * left out instead of linking to a route that does not exist.
     *
     * @return array<int, array{url: string, title: string, description: string}>
     */
    private function quickAccessPages(): array
    {
        $items = [];

        foreach (config('cms.pages', []) as $slug => $pageData) {
            if (! CmsPages::isBuilt($slug)) {
                continue;
            }

            $items[] = [
                'url' => route('admin.pages.show', $slug),
                'title' => $pageData['name'],
                'description' => count($pageData['sections']).' section',
            ];
        }

        return $items;
    }
}
