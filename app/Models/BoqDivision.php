<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BoqDivision extends Model
{
    protected $fillable = [
        'project_id',
        'nama_divisi',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
        ];
    }

    // ── Relationships ──────────────────────────────────────────────
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BoqItem::class, 'division_id')->orderBy('urutan');
    }

    // ── Computed ───────────────────────────────────────────────────
    public function getTotalSubtotalAttribute(): float
    {
        return (float) $this->items()->sum('subtotal');
    }

    public function getTotalRealisasiAttribute(): float
    {
        return (float) $this->items()->sum('realisasi');
    }

    public function getPctRealisasiAttribute(): float
    {
        $total = $this->total_subtotal;
        if ($total <= 0) return 0;
        return round(($this->total_realisasi / $total) * 100, 1);
    }
}
