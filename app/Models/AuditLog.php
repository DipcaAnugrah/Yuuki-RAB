<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public $timestamps = false; // hanya created_at via useCurrent()

    protected $fillable = [
        'user_id',
        'project_id',
        'aktivitas',
        'model_type',
        'model_id',
        'deskripsi',
        'before',
        'after',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'before'     => 'array',
            'after'      => 'array',
            'created_at' => 'datetime',
        ];
    }

    // ── Relationships ──────────────────────────────────
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    // ── Activity constants ─────────────────────────────
    const CREATE_PROJECT    = 'create_project';
    const UPDATE_PROJECT    = 'update_project';
    const DELETE_PROJECT    = 'delete_project';
    const CREATE_BOQ        = 'create_boq_item';
    const UPDATE_BOQ        = 'update_boq_item';
    const DELETE_BOQ        = 'delete_boq_item';
    const CREATE_DIVISION   = 'create_division';
    const UPDATE_DIVISION   = 'update_division';
    const DELETE_DIVISION   = 'delete_division';
    const CREATE_VERSION    = 'create_version';
    const LOCK_BASELINE     = 'lock_baseline';
    const UNLOCK_BASELINE   = 'unlock_baseline';
    const RESTORE_VERSION   = 'restore_version';
    const APPROVE_ACTION    = 'approve_action';
    const REJECT_ACTION     = 'reject_action';
    const UPDATE_PROGRESS   = 'update_progress';

    // ── Icon untuk tiap aktivitas ──────────────────────
    public function getIconAttribute(): string
    {
        return match($this->aktivitas) {
            self::CREATE_PROJECT, self::CREATE_VERSION => '➕',
            self::UPDATE_PROJECT, self::UPDATE_BOQ     => '✏️',
            self::DELETE_PROJECT, self::DELETE_BOQ     => '🗑️',
            self::LOCK_BASELINE                        => '🔒',
            self::UNLOCK_BASELINE                      => '🔓',
            self::RESTORE_VERSION                      => '↩️',
            self::APPROVE_ACTION                       => '✅',
            self::REJECT_ACTION                        => '❌',
            self::UPDATE_PROGRESS                      => '📊',
            default                                    => '📝',
        };
    }

    public function getColorAttribute(): string
    {
        return match($this->aktivitas) {
            self::CREATE_PROJECT, self::CREATE_VERSION,
            self::APPROVE_ACTION                       => 'var(--green)',
            self::DELETE_PROJECT, self::DELETE_BOQ,
            self::REJECT_ACTION                        => 'var(--red)',
            self::LOCK_BASELINE                        => 'var(--amber)',
            self::RESTORE_VERSION                      => 'var(--blue)',
            default                                    => 'var(--tx3)',
        };
    }

    // ── Scopes ─────────────────────────────────────────
    public function scopeForProject($query, int $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    public function scopeRecent($query, int $limit = 20)
    {
        return $query->orderByDesc('created_at')->limit($limit);
    }
}
