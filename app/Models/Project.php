<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_proyek',
        'nama_proyek',
        'client',
        'lokasi',
        'tipe_pekerjaan',
        'project_manager',
        'nilai_kontrak',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'progress',
        'retensi_pct',
        'keterangan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'nilai_kontrak'  => 'decimal:2',
            'tanggal_mulai'  => 'date',
            'tanggal_selesai'=> 'date',
            'progress'       => 'integer',
            'retensi_pct'    => 'integer',
        ];
    }

    // ── Relationships ──────────────────────────────────────────────
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function divisions(): HasMany
    {
        return $this->hasMany(BoqDivision::class)->orderBy('urutan');
    }

    public function boqItems(): HasManyThrough
    {
        return $this->hasManyThrough(BoqItem::class, BoqDivision::class, 'project_id', 'division_id');
    }

    // ── Scopes ─────────────────────────────────────────────────────
    public function scopeSearch($query, ?string $keyword)
    {
        if (blank($keyword)) return $query;

        return $query->where(function ($q) use ($keyword) {
            $q->where('nama_proyek', 'like', "%{$keyword}%")
              ->orWhere('client', 'like', "%{$keyword}%")
              ->orWhere('kode_proyek', 'like', "%{$keyword}%")
              ->orWhere('lokasi', 'like', "%{$keyword}%")
              ->orWhere('project_manager', 'like', "%{$keyword}%");
        });
    }

    public function scopeFilterStatus($query, ?string $status)
    {
        if (blank($status) || $status === 'all') return $query;
        return $query->where('status', $status);
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['cancelled']);
    }

    // ── Computed Attributes ────────────────────────────────────────
    /**
     * Total RAB dari semua item BOQ
     */
    public function getTotalRabAttribute(): float
    {
        return (float) $this->boqItems()->sum('subtotal');
    }

    /**
     * Total realisasi dari semua item BOQ
     */
    public function getTotalRealisasiAttribute(): float
    {
        return (float) $this->boqItems()->sum('realisasi');
    }

    /**
     * Deviasi biaya (positif = under, negatif = over)
     */
    public function getDeviasiAttribute(): float
    {
        return $this->total_rab - $this->total_realisasi;
    }

    /**
     * Apakah over budget
     */
    public function getIsOverBudgetAttribute(): bool
    {
        return $this->total_realisasi > $this->total_rab && $this->total_rab > 0;
    }

    /**
     * Serapan anggaran dalam persen
     */
    public function getSerapanPctAttribute(): float
    {
        if ($this->total_rab <= 0) return 0;
        return round(($this->total_realisasi / $this->total_rab) * 100, 1);
    }

    /**
     * Durasi proyek dalam hari
     */
    public function getDurasiHariAttribute(): ?int
    {
        if (!$this->tanggal_mulai || !$this->tanggal_selesai) return null;
        return $this->tanggal_mulai->diffInDays($this->tanggal_selesai);
    }

    /**
     * Label status dalam Bahasa Indonesia
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft'     => 'Draft',
            'planning'  => 'Planning',
            'running'   => 'Berjalan',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default     => ucfirst($this->status),
        };
    }

    /**
     * CSS class untuk status pill
     */
    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            'running'   => 'pill-progress',
            'planning'  => 'pill-planning',
            'completed' => 'pill-done',
            'cancelled' => 'pill-hold',
            'draft'     => 'pill-draft',
            default     => 'pill-draft',
        };
    }

    // ── Static Helpers ─────────────────────────────────────────────
    /**
     * Generate kode proyek unik: PRJ-YYYY-XXXX
     */
    public static function generateKode(): string
    {
        $year  = now()->format('Y');
        $count = static::withTrashed()->whereYear('created_at', $year)->count() + 1;
        return 'PRJ-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public static function statusOptions(): array
    {
        return [
            'draft'     => 'Draft',
            'planning'  => 'Planning',
            'running'   => 'Berjalan',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
    }

    public static function tipeOptions(): array
    {
        return [
            'Sipil & Struktur',
            'Bangunan Gedung',
            'Interior & Finishing',
            'Interior',
            'Renovasi Gedung',
            'Bangunan Hunian',
            'Bangunan Industri',
            'Pekerjaan Khusus',
            'Lainnya',
        ];
    }
}
