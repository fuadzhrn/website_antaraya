<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A minimal, append-only record of one CMS workflow event (Draft saved,
 * Published, Discarded, Revision restored, SEO workflow, Media
 * uploaded/deleted). Never stores full JSON content or a raw source URL —
 * only which event happened, on which page/section, and who did it.
 * `changes` holds old/new values per key for published partnership settings.
 */
#[Fillable(['event', 'page_slug', 'section_key', 'changes', 'causer_id'])]
class ActivityLog extends Model
{
    const UPDATED_AT = null;

    protected function casts(): array
    {
        return ['changes' => 'array'];
    }

    public function causer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'causer_id');
    }

    /** Kalimat singkat untuk Dashboard, mis. "Publish section Hero — Beranda". */
    public function description(): string
    {
        $action = match ($this->event) {
            'content.draft_saved' => 'Simpan draft section',
            'content.published' => 'Publish section',
            'content.draft_discarded' => 'Buang draft section',
            'content.revision_restored' => 'Pulihkan revisi section',
            'seo.draft_saved' => 'Simpan draft SEO',
            'seo.published' => 'Publish SEO',
            'seo.draft_discarded' => 'Buang draft SEO',
            'settings.partnership_draft_saved' => 'Simpan draft angka kemitraan',
            'settings.partnership_draft_discarded' => 'Buang draft angka kemitraan',
            'settings.partnership_published' => 'Publish angka kemitraan',
            'media.uploaded' => 'Upload media',
            'media.deleted' => 'Hapus media',
            'media.imported' => 'Impor gambar bawaan ke Media Library',
            'admin.password_changed_cli' => 'Ganti password admin dari server',
            'admin.created_cli' => 'Buat akun admin dari server',
            default => $this->event,
        };

        $page = $this->page_slug ? config("cms.pages.{$this->page_slug}.name", $this->page_slug) : null;
        $section = $this->page_slug && $this->section_key
            ? config("cms.pages.{$this->page_slug}.sections.{$this->section_key}.name", $this->section_key)
            : null;

        return trim($action.' '.implode(' — ', array_filter([$section, $page])));
    }
}
