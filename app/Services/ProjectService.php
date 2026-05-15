<?php
// =====================================================================
// REPLACE app/Services/ProjectService.php
// Tambahkan audit logging ke semua operasi CRUD
// =====================================================================

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ProjectService
{
    public function __construct(
        private readonly AuditService $audit,
    ) {}

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return Project::query()
            ->with('creator:id,name')
            ->search($filters['search'] ?? null)
            ->filterStatus($filters['status'] ?? null)
            ->when(!empty($filters['sort']), function ($q) use ($filters) {
                $col = in_array($filters['sort'], ['nama_proyek','nilai_kontrak','created_at','progress','status'])
                    ? $filters['sort'] : 'created_at';
                $dir = ($filters['dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
                $q->orderBy($col, $dir);
            }, fn($q) => $q->orderBy('created_at', 'desc'))
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data, User $creator): Project
    {
        return DB::transaction(function () use ($data, $creator) {
            $data['kode_proyek'] = Project::generateKode();
            $data['created_by']  = $creator->id;

            $project = Project::create($data);

            // Audit log
            $this->audit->log(
                AuditLog::CREATE_PROJECT,
                "Proyek \"{$project->nama_proyek}\" ({$project->kode_proyek}) dibuat",
                $project->id,
                [],
                ['nama_proyek' => $project->nama_proyek, 'nilai_kontrak' => $project->nilai_kontrak],
                Project::class,
                $project->id,
            );

            // Buat versi RAB awal otomatis (v1.0)
            app(RabVersionService::class)->createInitialVersion($project, $creator);

            return $project;
        });
    }

    public function update(Project $project, array $data): Project
    {
        return DB::transaction(function () use ($project, $data) {
            $before = $project->only(['nama_proyek', 'status', 'progress', 'nilai_kontrak']);
            $project->update($data);
            $after = $project->fresh()->only(['nama_proyek', 'status', 'progress', 'nilai_kontrak']);

            $this->audit->log(
                AuditLog::UPDATE_PROJECT,
                "Proyek \"{$project->nama_proyek}\" diperbarui",
                $project->id,
                $before,
                $after,
                Project::class,
                $project->id,
            );

            return $project->fresh();
        });
    }

    public function delete(Project $project): bool
    {
        return DB::transaction(function () use ($project) {
            $this->audit->log(
                AuditLog::DELETE_PROJECT,
                "Proyek \"{$project->nama_proyek}\" ({$project->kode_proyek}) dihapus",
                $project->id,
                ['nama_proyek' => $project->nama_proyek, 'kode_proyek' => $project->kode_proyek],
                [],
                Project::class,
                $project->id,
            );
            return $project->delete();
        });
    }

    public function dashboardStats(): array
    {
        $all = Project::query()
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'running'   THEN 1 ELSE 0 END) as running,
                SUM(CASE WHEN status = 'planning'  THEN 1 ELSE 0 END) as planning,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                SUM(nilai_kontrak)  as total_kontrak,
                AVG(progress)       as avg_progress
            ")
            ->first();

        $totalItemBoq = \App\Models\BoqItem::count();
        $totalVersions= \App\Models\RabVersion::count();

        return [
            'total'          => (int)   $all->total,
            'running'        => (int)   $all->running,
            'planning'       => (int)   $all->planning,
            'completed'      => (int)   $all->completed,
            'cancelled'      => (int)   $all->cancelled,
            'total_kontrak'  => (float) ($all->total_kontrak ?? 0),
            'avg_progress'   => (float) round($all->avg_progress ?? 0, 1),
            'total_boq_item' => (int)   $totalItemBoq,
            'total_versions' => (int)   $totalVersions,
        ];
    }

    public function recentProjects(int $limit = 5): Collection
    {
        return Project::query()
            ->with('creator:id,name')
            ->active()
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function updateProgress(Project $project, int $progress): Project
    {
        $before = $project->progress;
        $project->update(['progress' => max(0, min(100, $progress))]);

        if ($progress >= 100 && $project->status === 'running') {
            $project->update(['status' => 'completed']);
        }

        $this->audit->log(
            AuditLog::UPDATE_PROGRESS,
            "Progress proyek \"{$project->nama_proyek}\" diperbarui: {$before}% → {$progress}%",
            $project->id,
            ['progress' => $before],
            ['progress' => $project->fresh()->progress],
            Project::class,
            $project->id,
        );

        return $project->fresh();
    }
}
