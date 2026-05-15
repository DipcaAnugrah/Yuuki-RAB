<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoqItem extends Model
{
    protected $fillable = [
        'division_id',
        'kode_item',
        'nama_item',
        'volume',
        'satuan',
        'harga_satuan',
        'subtotal',
        'realisasi',
        'keterangan',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'volume'       => 'decimal:4',
            'harga_satuan' => 'decimal:2',
            'subtotal'     => 'decimal:2',
            'realisasi'    => 'decimal:2',
            'urutan'       => 'integer',
        ];
    }

    // ── Auto-calculate subtotal on save ────────────────────────────
    protected static function booting(): void
    {
        static::saving(function (BoqItem $item) {
            $item->subtotal = round($item->volume * $item->harga_satuan, 2);
        });
    }

    // ── Relationships ──────────────────────────────────────────────
    public function division(): BelongsTo
    {
        return $this->belongsTo(BoqDivision::class, 'division_id');
    }

    // ── Computed ───────────────────────────────────────────────────
    public function getDeviasiAttribute(): float
    {
        return (float) $this->subtotal - (float) $this->realisasi;
    }

    public function getIsOverAttribute(): bool
    {
        return $this->realisasi > $this->subtotal && $this->subtotal > 0;
    }

    public static function satuanOptions(): array
    {
        return ['m²','m³','m\'','kg','ton','unit','Ls','titik','set','buah','liter'];
    }
}
