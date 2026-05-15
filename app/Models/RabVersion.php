<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RabVersion extends Model
{
    protected $fillable = [
        'project_id',
        'version_number',
        'catatan_revisi',
        'dibuat_oleh',
        'tanggal_revisi',
        'is_active',
        'is_locked',
        'locked_at',
        'locked_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active'      => 'boolean',
            'is_locked'      => 'boolean',
            'locked_at'      => 'datetime',
            'tanggal_revisi' => 'datetime',
        ];
    }

    // ── Relationships ──────────────────────────────────
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function locker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    public function divisions(): HasMany
    {
        return $this->hasMany(BoqDivision::class, 'version_id')->orderBy('urutan');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(Approval::class, 'version_id');
    }

    // ── Computed ───────────────────────────────────────
    public function getTotalRabAttribute(): float
    {
        return (float) $this->divisions()
            ->join('boq_items', 'boq_divisions.id', '=', 'boq_items.division_id')
            ->sum('boq_items.subtotal');
    }

    public function getIsEditableAttribute(): bool
    {
        return $this->is_active && !$this->is_locked;
    }

    public function getStatusLabelAttribute(): string
    {
        if ($this->is_locked)  return 'Terkunci';
        if ($this->is_active)  return 'Aktif';
        return 'Arsip';
    }

    public function getStatusClassAttribute(): string
    {
        if ($this->is_locked)  return 'pill-hold';
        if ($this->is_active)  return 'pill-progress';
        return 'pill-draft';
    }

    // ── Static helpers ─────────────────────────────────
    /**
     * Generate next version number untuk project
     * Logic: jika sudah ada v1.0, berikutnya v1.1, v1.2 dst
     * Major bump (v2.0) hanya saat explicit
     */
    public static function nextVersionNumber(int $projectId, bool $majorBump = false): string
    {
        $last = static::where('project_id', $projectId)
                      ->orderByDesc('id')
                      ->value('version_number');

        if (!$last) return 'v1.0';

        // Parse: "v1.2" → major=1, minor=2
        preg_match('/^v(\d+)\.(\d+)$/', $last, $m);
        $major = (int)($m[1] ?? 1);
        $minor = (int)($m[2] ?? 0);

        if ($majorBump) {
            return 'v' . ($major + 1) . '.0';
        }
        return 'v' . $major . '.' . ($minor + 1);
    }
}
