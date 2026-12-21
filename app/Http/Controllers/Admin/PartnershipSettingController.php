<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePartnershipDraftRequest;
use App\Services\PartnershipSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

/**
 * Draft -> publish untuk variabel kemitraan. Halamannya sendiri dirender
 * SiteSettingController (satu halaman Pengaturan Website).
 */
class PartnershipSettingController extends Controller
{
    public function __construct(private readonly PartnershipSettingsService $partnership)
    {
    }

    public function saveDraft(UpdatePartnershipDraftRequest $request): RedirectResponse
    {
        $saved = $this->partnership->saveDraft($request->validated(), $request->user());

        return $this->back()->with(...$saved
            ? ['success', 'Draft kemitraan disimpan. Website masih memakai angka yang lama sampai Anda menekan Publikasikan.']
            : ['info', 'Nilainya sama dengan yang sedang tayang, jadi tidak ada draft yang disimpan.']);
    }

    public function publish(Request $request): RedirectResponse
    {
        try {
            $changes = $this->partnership->publish($request->user());
        } catch (RuntimeException $e) {
            return match ($e->getMessage()) {
                'no_draft' => $this->back()->with('error', 'Tidak ada draft kemitraan yang dapat dipublikasikan.'),
                'invalid_draft' => $this->back()->with('error', 'Draft tidak dapat dipublikasikan karena ada nilai yang tidak valid. Periksa lalu simpan ulang draft.'),
                default => throw $e,
            };
        }

        return $this->back()->with('success', count($changes).' nilai kemitraan berhasil dipublikasikan ke website.');
    }

    public function discardDraft(Request $request): RedirectResponse
    {
        $this->partnership->discardDraft($request->user());

        return $this->back()->with('success', 'Draft kemitraan dibuang. Angka di website tidak berubah.');
    }

    private function back(): RedirectResponse
    {
        return redirect(route('admin.settings.index').'#partnership');
    }
}
