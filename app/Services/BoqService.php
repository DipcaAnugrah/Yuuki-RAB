<?php
// =====================================================================
// REPLACE app/Services/BoqService.php
// Tambahkan: audit logging + version lock validation
// =====================================================================

namespace App\Services;

use App\Models\AuditLog;
use App\Models\BoqDivision;
use App\Models\BoqItem;
use App\Models\Project;
use App\Models\RabVersion;
use Illuminate\Support\Facades\DB;

class BoqService
{
    public function __construct(
        private readonly AuditService $audit,
    ) {}

    // ── Helpers ────────────────────────────────────────

    /**
     * Guard: pastikan versi aktif tidak terkunci sebelum edit.
     * Throw exception jika terkunci.
     */
    private function guardLocked(int $projectId): void
    {
        $active = RabVersion::where('project_id', $projectId)
            ->where('is_active', true)
            ->first();

        if ($active && $active->is_locked) {
            throw new \RuntimeException(
                "Versi aktif ({$active->version_number}) sedang terkunci. " .
                "Buat revisi baru untuk melakukan perubahan."
            );
        }
    }

    /**
     * Ambil version_id dari versi aktif proyek.
     */
    private function activeVersionId(int $projectId): ?int
    {
        return RabVersion::where('project_id', $projectId)
            ->where('is_active', true)
            ->value('id');
    }

    // ── Division ───────────────────────────────────────

    public function getDivisionsWithItems(Project $project, ?int $versionId = null): \Illuminate\Database\Eloquent\Collection
    {
        $vId = $versionId ?? $this->activeVersionId($project->id);

        return BoqDivision::with('items')
            ->where('project_id', $project->id)
            ->where('version_id', $vId)
            ->orderBy('urutan')
            ->get();
    }

    public function createDivision(array $data): BoqDivision
    {
        $this->guardLocked($data['project_id']);

        return DB::transaction(function () use ($data) {
            // Auto version_id
            if (!isset($data['version_id'])) {
                $data['version_id'] = $this->activeVersionId($data['project_id']);
            }
            if (!isset($data['urutan'])) {
                $max = BoqDivision::where('project_id', $data['project_id'])
                                  ->where('version_id', $data['version_id'])
                                  ->max('urutan') ?? 0;
                $data['urutan'] = $max + 1;
            }

            $div = BoqDivision::create($data);

            $this->audit->log(
                AuditLog::CREATE_DIVISION,
                "Divisi \"{$div->nama_divisi}\" ditambahkan",
                $data['project_id'],
                [],
                ['nama_divisi' => $div->nama_divisi],
                BoqDivision::class,
                $div->id,
            );

            return $div;
        });
    }

    public function updateDivision(BoqDivision $division, array $data): BoqDivision
    {
        $this->guardLocked($division->project_id);

        return DB::transaction(function () use ($division, $data) {
            $before = $division->only(['nama_divisi']);
            $division->update($data);

            $this->audit->log(
                AuditLog::UPDATE_DIVISION,
                "Divisi diperbarui: \"{$before['nama_divisi']}\" → \"{$division->fresh()->nama_divisi}\"",
                $division->project_id,
                $before,
                $division->fresh()->only(['nama_divisi']),
                BoqDivision::class,
                $division->id,
            );

            return $division->fresh();
        });
    }

    public function deleteDivision(BoqDivision $division): bool
    {
        $this->guardLocked($division->project_id);

        return DB::transaction(function () use ($division) {
            $this->audit->log(
                AuditLog::DELETE_DIVISION,
                "Divisi \"{$division->nama_divisi}\" dihapus beserta " . $division->items()->count() . " item",
                $division->project_id,
                ['nama_divisi' => $division->nama_divisi],
                [],
                BoqDivision::class,
                $division->id,
            );
            return $division->delete();
        });
    }

    // ── Item ───────────────────────────────────────────

    public function createItem(array $data): BoqItem
    {
        $div = BoqDivision::findOrFail($data['division_id']);
        $this->guardLocked($div->project_id);

        return DB::transaction(function () use ($data, $div) {
            if (!isset($data['version_id'])) {
                $data['version_id'] = $div->version_id;
            }
            if (!isset($data['urutan'])) {
                $max = BoqItem::where('division_id', $data['division_id'])->max('urutan') ?? 0;
                $data['urutan'] = $max + 1;
            }
            if (empty($data['kode_item'])) {
                $prefix = strtoupper(substr($div->nama_divisi, 0, 1));
                $count  = BoqItem::where('division_id', $data['division_id'])->count() + 1;
                $data['kode_item'] = $prefix . '.' . $count;
            }

            $item = BoqItem::create($data);

            $this->audit->log(
                AuditLog::CREATE_BOQ,
                "Item \"{$item->nama_item}\" ditambahkan ke divisi \"{$div->nama_divisi}\"",
                $div->project_id,
                [],
                ['nama_item' => $item->nama_item, 'subtotal' => $item->subtotal],
                BoqItem::class,
                $item->id,
            );

            return $item;
        });
    }

    public function updateItem(BoqItem $item, array $data): BoqItem
    {
        $div = $item->division;
        $this->guardLocked($div->project_id);

        return DB::transaction(function () use ($item, $data, $div) {
            $before = $item->only(['nama_item', 'volume', 'harga_satuan', 'subtotal']);
            $item->update($data);
            $after = $item->fresh()->only(['nama_item', 'volume', 'harga_satuan', 'subtotal']);

            $this->audit->log(
                AuditLog::UPDATE_BOQ,
                "Item \"{$item->nama_item}\" diperbarui (subtotal: Rp " .
                number_format($after['subtotal'], 0, ',', '.') . ")",
                $div->project_id,
                $before,
                $after,
                BoqItem::class,
                $item->id,
            );

            return $item->fresh();
        });
    }

    public function deleteItem(BoqItem $item): bool
    {
        $div = $item->division;
        $this->guardLocked($div->project_id);

        return DB::transaction(function () use ($item, $div) {
            $this->audit->log(
                AuditLog::DELETE_BOQ,
                "Item \"{$item->nama_item}\" dihapus dari divisi \"{$div->nama_divisi}\"",
                $div->project_id,
                ['nama_item' => $item->nama_item, 'subtotal' => $item->subtotal],
                [],
                BoqItem::class,
                $item->id,
            );
            return $item->delete();
        });
    }

    public function batchSaveItems(int $divisionId, array $rows): void
    {
        $div = BoqDivision::findOrFail($divisionId);
        $this->guardLocked($div->project_id);

        DB::transaction(function () use ($divisionId, $rows, $div) {
            $keepIds = collect($rows)->pluck('id')->filter()->values()->toArray();
            BoqItem::where('division_id', $divisionId)
                   ->whereNotIn('id', $keepIds)
                   ->delete();

            foreach ($rows as $idx => $row) {
                $row['division_id'] = $divisionId;
                $row['version_id']  = $div->version_id;
                $row['urutan']      = $idx + 1;

                if (!empty($row['id'])) {
                    BoqItem::find($row['id'])?->update($row);
                } else {
                    unset($row['id']);
                    BoqItem::create($row);
                }
            }

            $this->audit->log(
                AuditLog::UPDATE_BOQ,
                "Batch save " . count($rows) . " item pada divisi \"{$div->nama_divisi}\"",
                $div->project_id,
            );
        });
    }

    public function projectSummary(Project $project, ?int $versionId = null): array
    {
        $vId   = $versionId ?? $this->activeVersionId($project->id);
        $items = BoqItem::whereHas('division', fn($q) =>
            $q->where('project_id', $project->id)->where('version_id', $vId)
        );

        $totalRab       = (float) $items->sum('subtotal');
        $totalRealisasi = (float) $items->clone()->sum('realisasi');
        $deviasi        = $totalRab - $totalRealisasi;
        $serapan        = $totalRab > 0 ? round(($totalRealisasi / $totalRab) * 100, 1) : 0;
        $divisiCount    = BoqDivision::where('project_id', $project->id)
                                     ->where('version_id', $vId)->count();
        $itemCount      = $items->count();

        return compact('totalRab','totalRealisasi','deviasi','serapan','divisiCount','itemCount');
    }
}
