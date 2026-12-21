<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\PartnershipCalculationException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSettingsRequest;
use App\Models\Media;
use App\Services\PartnershipSettingsService;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function __construct(
        private readonly SettingsService $settingsService,
        private readonly PartnershipSettingsService $partnership,
    ) {
    }

    public function index(): View
    {
        $groups = config('site-settings.groups');
        $values = $this->settingsService->all();

        $mediaFieldValues = [];
        foreach ($groups as $groupKey => $groupData) {
            foreach ($groupData['fields'] as $fieldKey => $fieldData) {
                if ($fieldData['type'] !== 'media') {
                    continue;
                }

                $mediaFieldValues["{$groupKey}.{$fieldKey}"] = $this->settingsService->getMedia("{$groupKey}.{$fieldKey}");
            }
        }

        return view('admin.settings.index', [
            'groups' => $groups,
            'values' => $values,
            'mediaFieldValues' => $mediaFieldValues,
            'recentMedia' => Media::images()->latest()->limit(24)->get(),
            'partnership' => $this->partnershipPanel(),
        ]);
    }

    public function update(UpdateSiteSettingsRequest $request): RedirectResponse
    {
        $flat = [];

        foreach ($request->validated('settings', []) as $groupKey => $fields) {
            foreach ($fields as $fieldKey => $value) {
                $flat["{$groupKey}.{$fieldKey}"] = $value;
            }
        }

        $this->settingsService->setMany($flat, $request->user());

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan website berhasil diperbarui.');
    }

    /**
     * Data panel kemitraan. "Contoh hasil" dihitung di server dari draft
     * tersimpan bila ada, sehingga admin melihat dampaknya sebelum publish.
     *
     * @return array<string, mixed>
     */
    private function partnershipPanel(): array
    {
        $draft = $this->partnership->draft();
        $values = $this->partnership->editorValues($draft);

        try {
            $calculator = $this->partnership->draftCalculator($draft);
            $examples = $this->partnership->examples($calculator, [1, 3, $calculator->kuotaUnit()]);
        } catch (PartnershipCalculationException) {
            $examples = []; // Nilai rusak di database: form tetap harus bisa dibuka.
        }

        return [
            'label' => config('site-settings.groups.partnership.label'),
            'sections' => config('site-settings.groups.partnership.sections'),
            'fields' => $this->partnership->fields(),
            'values' => $values,
            'draft' => $draft,
            'changes' => $draft ? $this->partnership->changes($this->partnership->published(), $values) : [],
            'examples' => $examples,
            'persen_antaraya' => $this->partnership->display('persen_mitra', round(100 - $values['persen_mitra'], 2)),
            'history' => $this->partnership->recentPublications(),
            'display' => $this->partnership->display(...),
        ];
    }
}
