<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Approval extends Model
{
    protected $fillable = [
        'project_id',
        'version_id',
        'requested_by',
        'reviewed_by',
        'jenis',
        'judul',
        'deskripsi',
        'catatan_reviewer',
        'status',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    // ── Relationships ──────────────────────────────────
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(RabVersion::class, 'version_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // ── Constants ──────────────────────────────────────
    const JENIS_LOCK_BASELINE   = 'lock_baseline';
    const JENIS_RESTORE_VERSION = 'restore_version';
    const JENIS_UPDATE_RAB      = 'update_rab';
    const JENIS_TERMIN          = 'termin';

    // ── Computed ───────────────────────────────────────
    public function getIsPendingAttribute(): bool
    {
        return $this->status === 'pending';
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'  => 'Menunggu',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default    => ucfirst($this->status),
        };
    }

    public function getStatusClassAttribute(): string
    {
        return match($this->status) {
            'pending'  => 'pill-planning',
            'approved' => 'pill-done',
            'rejected' => 'pill-hold',
            default    => 'pill-draft',
        };
    }

    public function getWaitingDurationAttribute(): string
    {
        if ($this->status !== 'pending') return '';
        $mins = now()->diffInMinutes($this->created_at);
        if ($mins < 60)  return $mins . ' menit';
        if ($mins < 1440) return round($mins/60) . ' jam';
        return round($mins/1440) . ' hari';
    }

    // ── Scopes ─────────────────────────────────────────
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeForProject($query, int $projectId)
    {
        return $query->where('project_id', $projectId);
    }
}
