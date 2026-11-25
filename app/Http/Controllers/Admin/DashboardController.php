<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Support\Facades\Route;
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
            'newMessageCount' => ContactMessage::query()->where('status', ContactMessage::STATUS_NEW)->count(),
            'draftSectionCount' => PageSection::query()->where('workflow_status', PageSection::WORKFLOW_DRAFT)->count(),
            'draftSeoCount' => Page::query()->where('seo_workflow_status', Page::SEO_WORKFLOW_DRAFT)->count(),
        ]);
    }

    /**
     * Pages from config('cms.pages') that already have an admin editor
     * route — pages without one (e.g. the Tahap 1 Beranda placeholder) are
     * left out instead of linking to a route that does not exist.
     *
     * @return array<int, array{route: string, title: string, description: string}>
     */
    private function quickAccessPages(): array
    {
        $items = [];

        foreach (config('cms.pages', []) as $slug => $pageData) {
            $route = 'admin.pages.'.$slug;

            if (! Route::has($route)) {
                continue;
            }

            $items[] = [
                'route' => $route,
                'title' => $pageData['name'],
                'description' => $pageData['description'] ?? '',
            ];
        }

        return $items;
    }
}
