<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Draft satu grup settings. Ditulis hanya oleh PartnershipSettingsService;
 * tidak pernah dibaca oleh situs publik.
 */
class SiteSettingDraft extends Model
{
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return ['values' => 'array'];
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
