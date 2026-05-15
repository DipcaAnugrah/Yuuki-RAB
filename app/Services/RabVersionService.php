<?php

namespace App\Services;

use App\Models\BoqDivision;
use App\Models\BoqItem;
use App\Models\AuditLog;
use App\Models\Project;
use App\Models\RabVersion;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RabVersionService
{
    public function __construct(
        private readonly AuditService $audit
    ) {}

    // ── Create Version ─────────────────────────────────

    /**
     * Buat versi pertama untuk proyek (v1.0).
     * Dipanggil otomatis saat proyek dibuat.
     */
    public function createInitialVersion(Project $project, User $user): RabVersion
    {
        return DB::transaction(function () use ($project, $user) {
            $version = RabVersion::create([
                'project_id'     => $project->id,
                'version_number' => 'v1.0',
                'catatan_revisi' => 'Versi awal RAB',
                'dibuat_oleh'    => $user->id,
                'is_active'      => true,
                'is_locked'      => false,
            ]);

            $this->audit->log(
                AuditLog::CREATE_VERSION,
                "Versi awal v1.0 dibuat untuk proyek \"{$project->nama_proyek}\"",
                $project->id,
                [],
                ['version' => 'v1.0'],
                RabVersion::class,
                $version->id,
            );

            return $version;
        });
    }

    /**
     * Clone versi aktif menjadi versi baru.
     * Data lama tetap aman — tidak dihapus.
     */
    public function createRevision(
        Project $project,
        string  $catatan,
        bool    $majorBump = false,
        ?User   $user = null
    ): RabVersion {
        $user ??= Auth::user();

        return DB::transaction(function () use ($project, $catatan, $majorBump, $user) {
            $activeVersion = $this->getActiveVersion($project);

            // Nonaktifkan versi aktif saat ini
            if ($activeVersion) {
                $activeVersion->update(['is_active' => false]);
            }

            // Buat versi baru
            $newVersionNum = RabVersion::nextVersionNumber($project->id, $majorBump);
            $newVersion = RabVersion::create([
                'project_id'     => $project->id,
                'version_number' => $newVersionNum,
                'catatan_revisi' => $catatan,
                'dibuat_oleh'    => $user->id,
                'is_active'      => true,
                'is_locked'      => false,
            ]);

            // Clone divisions & items dari versi aktif sebelumnya
            if ($activeVersion) {
                $this->cloneDivisionsToVersion($activeVersion, $newVersion);
            }

            $this->audit->log(
                AuditLog::CREATE_VERSION,
                "Revisi {$newVersionNum} dibuat: \"{$catatan}\"",
                $project->id,
                ['previous_version' => $activeVersion?->version_number],
                ['new_version' => $newVersionNum, 'catatan' => $catatan],
                RabVersion::class,
                $newVersion->id,
            );

            return $newVersion;
        });
    }

    /**
     * Clone semua divisions + items dari satu versi ke versi lain.
     * Data asli tidak tersentuh.
     */
    private function cloneDivisionsToVersion(RabVersion $from, RabVersion $to): void
    {
        $divisions = BoqDivision::with('items')
            ->where('version_id', $from->id)
            ->orderBy('urutan')
            ->get();

        foreach ($divisions as $div) {
            $newDiv = BoqDivision::create([
                'project_id'  => $to->project_id,
                'version_id'  => $to->id,
                'nama_divisi' => $div->nama_divisi,
                'urutan'      => $div->urutan,
            ]);

            foreach ($div->items as $item) {
                BoqItem::create([
                    'division_id'  => $newDiv->id,
                    'version_id'   => $to->id,
                    'kode_item'    => $item->kode_item,
                    'nama_item'    => $item->nama_item,
                    'volume'       => $item->volume,
                    'satuan'       => $item->satuan,
                    'harga_satuan' => $item->harga_satuan,
                    'subtotal'     => $item->subtotal,
                    'realisasi'    => $item->realisasi,
                    'keterangan'   => $item->keterangan,
                    'urutan'       => $item->urutan,
                ]);
            }
        }
    }

    // ── Baseline Lock ──────────────────────────────────

    /**
     * Lock versi aktif sebagai baseline.
     * Setelah ini, edit hanya bisa via versi baru.
     */
    public function lockBaseline(RabVersion $version, ?User $user = null): RabVersion
    {
        $user ??= Auth::user();

        if ($version->is_locked) {
            throw new \RuntimeException("Versi {$version->version_number} sudah terkunci.");
        }

        return DB::transaction(function () use ($version, $user) {
            $version->update([
                'is_locked' => true,
                'locked_at' => now(),
                'locked_by' => $user->id,
            ]);

            $this->audit->log(
                AuditLog::LOCK_BASELINE,
                "Baseline {$version->version_number} dikunci oleh {$user->name}",
                $version->project_id,
                ['is_locked' => false],
                ['is_locked' => true, 'locked_at' => now()->toDateTimeString()],
                RabVersion::class,
                $version->id,
            );

            return $version->fresh();
        });
    }

    /**
     * Unlock versi (admin only).
     */
    public function unlockBaseline(RabVersion $version, ?User $user = null): RabVersion
    {
        $user ??= Auth::user();

        return DB::transaction(function () use ($version, $user) {
            $version->update([
                'is_locked' => false,
                'locked_at' => null,
                'locked_by' => null,
            ]);

            $this->audit->log(
                AuditLog::UNLOCK_BASELINE,
                "Kunci baseline {$version->version_number} dibuka oleh {$user->name}",
                $version->project_id,
                ['is_locked' => true],
                ['is_locked' => false],
                RabVersion::class,
                $version->id,
            );

            return $version->fresh();
        });
    }

    // ── Restore Version ────────────────────────────────

    /**
     * Restore versi lama menjadi aktif.
     * Versi aktif saat ini dinonaktifkan (tidak dihapus).
     * Clone dari versi lama dibuat sebagai versi baru aktif.
     */
    public function restoreVersion(RabVersion $targetVersion, string $catatan, ?User $user = null): RabVersion
    {
        $user ??= Auth::user();

        return DB::transaction(function () use ($targetVersion, $catatan, $user) {
            $project = $targetVersion->project;

            // Buat catatan restore
            $notes = "Restore dari {$targetVersion->version_number}: {$catatan}";
            $restoredVersion = $this->createRevision($project, $notes, false, $user);

            // Override konten versi baru dengan konten dari versi target
            // Hapus dulu hasil clone dari active version
            BoqDivision::where('version_id', $restoredVersion->id)->delete();

            // Clone dari versi yang di-restore
            $this->cloneDivisionsToVersion($targetVersion, $restoredVersion);

            $this->audit->log(
                AuditLog::RESTORE_VERSION,
                "Versi {$targetVersion->version_number} di-restore menjadi {$restoredVersion->version_number}",
                $project->id,
                ['restored_from' => $targetVersion->version_number],
                ['new_version' => $restoredVersion->version_number],
                RabVersion::class,
                $restoredVersion->id,
            );

            return $restoredVersion;
        });
    }

    // ── Queries ────────────────────────────────────────

    public function getActiveVersion(Project $project): ?RabVersion
    {
        return RabVersion::where('project_id', $project->id)
            ->where('is_active', true)
            ->first();
    }

    public function getAllVersions(Project $project): Collection
    {
        return RabVersion::with(['creator:id,name', 'locker:id,name'])
            ->where('project_id', $project->id)
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Compare dua versi: kembalikan diff divisions & items.
     */
    public function compareVersions(RabVersion $versionA, RabVersion $versionB): array
    {
        $divsA = BoqDivision::with('items')
            ->where('version_id', $versionA->id)
            ->orderBy('urutan')
            ->get()
            ->keyBy('nama_divisi');

        $divsB = BoqDivision::with('items')
            ->where('version_id', $versionB->id)
            ->orderBy('urutan')
            ->get()
            ->keyBy('nama_divisi');

        $allDivNames = $divsA->keys()->merge($divsB->keys())->unique()->values();
        $diff = [];

        foreach ($allDivNames as $divName) {
            $divA = $divsA->get($divName);
            $divB = $divsB->get($divName);

            $totalA = $divA ? $divA->items->sum('subtotal') : 0;
            $totalB = $divB ? $divB->items->sum('subtotal') : 0;

            $diff[] = [
                'divisi'   => $divName,
                'total_a'  => $totalA,
                'total_b'  => $totalB,
                'selisih'  => $totalB - $totalA,
                'pct'      => $totalA > 0 ? round((($totalB - $totalA) / $totalA) * 100, 1) : null,
                'status'   => match(true) {
                    $divA === null => 'added',
                    $divB === null => 'removed',
                    $totalA !== $totalB => 'changed',
                    default => 'same',
                },
            ];
        }

        return [
            'version_a'   => $versionA,
            'version_b'   => $versionB,
            'total_a'     => $divsA->sum(fn($d) => $d->items->sum('subtotal')),
            'total_b'     => $divsB->sum(fn($d) => $d->items->sum('subtotal')),
            'diff'        => $diff,
        ];
    }
}
