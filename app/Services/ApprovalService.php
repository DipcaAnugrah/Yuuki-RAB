<?php

namespace App\Services;

use App\Models\Approval;
use App\Models\AuditLog;
use App\Models\Project;
use App\Models\RabVersion;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ApprovalService
{
    public function __construct(
        private readonly AuditService $audit
    ) {}

    // ── Create ─────────────────────────────────────────

    public function request(
        Project     $project,
        string      $jenis,
        string      $judul,
        string      $deskripsi = '',
        ?RabVersion $version   = null,
        ?User       $requester = null,
    ): Approval {
        $requester ??= auth()->user();

        return DB::transaction(function () use ($project, $jenis, $judul, $deskripsi, $version, $requester) {
            // Cek apakah sudah ada pending approval untuk jenis yang sama
            $existing = Approval::where('project_id', $project->id)
                ->where('jenis', $jenis)
                ->pending()
                ->exists();

            if ($existing) {
                throw new \RuntimeException("Sudah ada approval \"{$jenis}\" yang masih pending untuk proyek ini.");
            }

            $approval = Approval::create([
                'project_id'   => $project->id,
                'version_id'   => $version?->id,
                'requested_by' => $requester->id,
                'jenis'        => $jenis,
                'judul'        => $judul,
                'deskripsi'    => $deskripsi,
                'status'       => 'pending',
            ]);

            $this->audit->log(
                AuditLog::APPROVE_ACTION,
                "Approval \"{$judul}\" diajukan oleh {$requester->name}",
                $project->id,
                [],
                ['jenis' => $jenis, 'status' => 'pending'],
                Approval::class,
                $approval->id,
            );

            return $approval;
        });
    }

    // ── Review ─────────────────────────────────────────

    public function approve(Approval $approval, string $catatan = '', ?User $reviewer = null): Approval
    {
        $reviewer ??= auth()->user();

        return DB::transaction(function () use ($approval, $catatan, $reviewer) {
            if (!$approval->is_pending) {
                throw new \RuntimeException('Approval ini sudah diproses sebelumnya.');
            }

            $approval->update([
                'status'           => 'approved',
                'reviewed_by'      => $reviewer->id,
                'catatan_reviewer' => $catatan,
                'reviewed_at'      => now(),
            ]);

            $this->audit->log(
                AuditLog::APPROVE_ACTION,
                "Approval \"{$approval->judul}\" disetujui oleh {$reviewer->name}",
                $approval->project_id,
                ['status' => 'pending'],
                ['status' => 'approved', 'reviewer' => $reviewer->name],
                Approval::class,
                $approval->id,
            );

            return $approval->fresh(['requester', 'reviewer', 'project']);
        });
    }

    public function reject(Approval $approval, string $catatan, ?User $reviewer = null): Approval
    {
        $reviewer ??= auth()->user();

        if (blank($catatan)) {
            throw new \InvalidArgumentException('Catatan penolakan wajib diisi.');
        }

        return DB::transaction(function () use ($approval, $catatan, $reviewer) {
            if (!$approval->is_pending) {
                throw new \RuntimeException('Approval ini sudah diproses sebelumnya.');
            }

            $approval->update([
                'status'           => 'rejected',
                'reviewed_by'      => $reviewer->id,
                'catatan_reviewer' => $catatan,
                'reviewed_at'      => now(),
            ]);

            $this->audit->log(
                AuditLog::REJECT_ACTION,
                "Approval \"{$approval->judul}\" ditolak oleh {$reviewer->name}: {$catatan}",
                $approval->project_id,
                ['status' => 'pending'],
                ['status' => 'rejected', 'catatan' => $catatan],
                Approval::class,
                $approval->id,
            );

            return $approval->fresh(['requester', 'reviewer', 'project']);
        });
    }

    // ── Queries ────────────────────────────────────────

    public function pendingApprovals(?int $projectId = null): Collection
    {
        return Approval::with(['project:id,nama_proyek,kode_proyek', 'requester:id,name', 'version:id,version_number'])
            ->when($projectId, fn($q) => $q->where('project_id', $projectId))
            ->pending()
            ->orderBy('created_at')
            ->get();
    }

    public function allApprovals(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return Approval::with(['project:id,nama_proyek', 'requester:id,name', 'reviewer:id,name'])
            ->when(!empty($filters['status']),     fn($q) => $q->where('status', $filters['status']))
            ->when(!empty($filters['project_id']), fn($q) => $q->where('project_id', $filters['project_id']))
            ->when(!empty($filters['jenis']),      fn($q) => $q->where('jenis', $filters['jenis']))
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Approval milik staff tertentu saja (difilter by requested_by).
     */
    public function myApprovals(int $userId, array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return Approval::with(['project:id,nama_proyek,kode_proyek', 'reviewer:id,name'])
            ->where('requested_by', $userId)
            ->when(!empty($filters['status']), fn($q) => $q->where('status', $filters['status']))
            ->when(!empty($filters['jenis']),  fn($q) => $q->where('jenis', $filters['jenis']))
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Stats approval milik staff tertentu saja.
     */
    public function myStats(int $userId): array
    {
        $base = Approval::where('requested_by', $userId);
        return [
            'pending'  => (clone $base)->where('status', 'pending')->count(),
            'approved' => (clone $base)->where('status', 'approved')->count(),
            'rejected' => (clone $base)->where('status', 'rejected')->count(),
            'oldest_pending_minutes' => (int) ((clone $base)->pending()->orderBy('created_at')->value('created_at')
                ? now()->diffInMinutes((clone $base)->pending()->orderBy('created_at')->value('created_at'))
                : 0),
        ];
    }

    public function pendingCount(): int
    {
        return Approval::pending()->count();
    }

    public function dashboardStats(): array
    {
        return [
            'pending'  => Approval::pending()->count(),
            'approved' => Approval::where('status', 'approved')->whereDate('updated_at', today())->count(),
            'rejected' => Approval::where('status', 'rejected')->whereDate('updated_at', today())->count(),
            'oldest_pending_minutes' => (int) (Approval::pending()
                ->orderBy('created_at')
                ->value('created_at')
                ? now()->diffInMinutes(Approval::pending()->orderBy('created_at')->value('created_at'))
                : 0),
        ];
    }
}