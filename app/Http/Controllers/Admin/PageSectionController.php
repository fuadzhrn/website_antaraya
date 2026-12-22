<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Page;
use App\Models\PageSection;
use App\Services\ContentWorkflowService;
use App\Services\PartnershipTextService;
use App\Support\CmsPages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View as ViewFactory;
use Illuminate\View\View;

/**
 * Satu editor untuk semua section di semua halaman: {page:slug}/{sectionKey}.
 *
 * Yang khusus per halaman hanya Form Request (Update{Slug}SectionRequest)
 * dan partial form (admin/pages/{slug}/sections/{section-key}-form), keduanya
 * ditemukan lewat konvensi nama di CmsPages. Publish, buang draft, preview,
 * dan revisi memakai controller workflow yang sudah ada.
 */
class PageSectionController extends Controller
{
    public function index(Page $page): View
    {
        abort_unless(CmsPages::isBuilt($page->slug), 404);

        return view('admin.pages.show', [
            'page' => $page,
            'sections' => $page->sections()->ordered()->get(),
            'publicUrl' => CmsPages::publicUrl($page->slug),
        ]);
    }

    public function edit(Page $page, string $sectionKey, PartnershipTextService $text): View
    {
        $section = $this->section($page, $sectionKey);

        // Untuk thumbnail "Gambar saat ini" di <x-admin::cms.image-fields>
        // (komponen tidak mewarisi variabel view, jadi lewat data bersama).
        ViewFactory::share('cmsPublishedContent', CmsPages::presenter($page->slug)->publishedContent($sectionKey));

        return view('admin.pages.section', [
            'page' => $page,
            'section' => $section->load('updatedBy', 'publishedBy'),
            'sectionKey' => $sectionKey,
            'content' => CmsPages::presenter($page->slug)->editorContent($sectionKey),
            'formView' => "admin.pages.{$page->slug}.sections.{$sectionKey}-form",
            'mediaItems' => Media::images()->latest()->limit(48)->get(),
            'placeholders' => $text->replacements(),
        ]);
    }

    public function update(Request $request, Page $page, string $sectionKey, ContentWorkflowService $workflow): RedirectResponse
    {
        $section = $this->section($page, $sectionKey);

        // Resolve dari container = Form Request langsung divalidasi.
        $form = app(CmsPages::requestClass($page->slug));

        $workflow->saveDraft($section, $form->sectionContent(), $form->boolean('is_active'), $request->user());

        return redirect()->route('admin.pages.sections.edit', [$page, $sectionKey])
            ->with('success', 'Draft disimpan. Website publik belum berubah sampai Anda menekan Publish.');
    }

    private function section(Page $page, string $sectionKey): PageSection
    {
        abort_unless(CmsPages::isBuilt($page->slug), 404);

        return $page->sections()->where('section_key', $sectionKey)->firstOrFail();
    }
}
