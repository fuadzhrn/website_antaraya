<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Page;
use App\Models\PageSection;
use App\Services\PartnershipSettingsService;
use App\Support\CmsPages;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function index(PartnershipSettingsService $partnership): View
    {
        $partnershipDraft = $partnership->draft();

        return view('admin.dashboard.index', [
            'quickAccessPages' => $this->quickAccessPages(),
            'draftSections' => $this->draftSections(),
            'draftSeoCount' => Page::query()->where('seo_workflow_status', Page::SEO_WORKFLOW_DRAFT)->count(),
            // Jumlah angka kemitraan yang nilai draft-nya berbeda dari nilai tayang.
            'partnershipDraftCount' => $partnershipDraft
                ? count($partnership->changes($partnership->published(), $partnership->editorValues($partnershipDraft)))
                : 0,
            'recentActivities' => ActivityLog::with('causer')->latest('id')->limit(5)->get(),
        ]);
    }

    /** @return array<int, array{label: string, page: string, url: string, updated_at: ?\Illuminate\Support\Carbon}> */
    private function draftSections(): array
    {
        return PageSection::query()
            ->with('page')
            ->where('workflow_status', PageSection::WORKFLOW_DRAFT)
            ->whereNotNull('draft_content')
            ->orderByDesc('draft_updated_at')
            ->get()
            ->filter(fn (PageSection $section) => $section->page && CmsPages::isBuilt($section->page->slug))
            ->map(fn (PageSection $section) => [
                'label' => config("cms.pages.{$section->page->slug}.sections.{$section->section_key}.name", $section->section_key),
                'page' => $section->page->name,
                'url' => route('admin.pages.sections.edit', [$section->page->slug, $section->section_key]),
                'updated_at' => $section->draft_updated_at,
            ])
            ->values()
            ->all();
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
