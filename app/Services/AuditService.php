<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    /**
     * Catat aktivitas ke audit_logs.
     *
     * @param string   $aktivitas  Konstanta dari AuditLog::CREATE_PROJECT dsb
     * @param string   $deskripsi  Teks deskripsi human-readable
     * @param int|null $projectId
     * @param array    $before     State sebelum (untuk update/delete)
     * @param array    $after      State sesudah (untuk create/update)
     * @param string|null $modelType  Model class (App\Models\Project)
     * @param int|null $modelId
     */
    public function log(
        string  $aktivitas,
        string  $deskripsi,
        ?int    $projectId  = null,
        array   $before     = [],
        array   $after      = [],
        ?string $modelType  = null,
        ?int    $modelId    = null,
    ): AuditLog {
        return AuditLog::create([
            'user_id'    => Auth::id(),
            'project_id' => $projectId,
            'aktivitas'  => $aktivitas,
            'model_type' => $modelType,
            'model_id'   => $modelId,
            'deskripsi'  => $deskripsi,
            'before'     => $before ?: null,
            'after'      => $after  ?: null,
            'ip_address' => request()->ip(),
            'user_agent' => substr(request()->userAgent() ?? '', 0, 255),
        ]);
    }

    /**
     * Ambil recent activity untuk dashboard widget.
     */
    public function recentActivity(int $limit = 15): \Illuminate\Database\Eloquent\Collection
    {
        return AuditLog::with(['user:id,name', 'project:id,nama_proyek,kode_proyek'])
            ->recent($limit)
            ->get();
    }

    /**
     * Ambil activity log untuk satu proyek.
     */
    public function projectActivity(int $projectId, int $limit = 30): \Illuminate\Database\Eloquent\Collection
    {
        return AuditLog::with('user:id,name')
            ->forProject($projectId)
            ->recent($limit)
            ->get();
    }

    /**
     * Filter log dengan kondisi tertentu.
     */
    public function filteredLogs(array $filters = [], int $perPage = 20): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return AuditLog::with(['user:id,name', 'project:id,nama_proyek,kode_proyek'])
            ->when(!empty($filters['aktivitas']), fn($q) => $q->where('aktivitas', $filters['aktivitas']))
            ->when(!empty($filters['project_id']), fn($q) => $q->where('project_id', $filters['project_id']))
            ->when(!empty($filters['user_id']), fn($q) => $q->where('user_id', $filters['user_id']))
            ->when(!empty($filters['dari']), fn($q) => $q->whereDate('created_at', '>=', $filters['dari']))
            ->when(!empty($filters['sampai']), fn($q) => $q->whereDate('created_at', '<=', $filters['sampai']))
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Summary stats untuk audit dashboard.
     */
    public function stats(): array
    {
        $today = AuditLog::whereDate('created_at', today())->count();
        $week  = AuditLog::where('created_at', '>=', now()->subWeek())->count();
        $byActivity = AuditLog::selectRaw('aktivitas, COUNT(*) as total')
            ->groupBy('aktivitas')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->pluck('total', 'aktivitas')
            ->toArray();

        return compact('today', 'week', 'byActivity');
    }
}
