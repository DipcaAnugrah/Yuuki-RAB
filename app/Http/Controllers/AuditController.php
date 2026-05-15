<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Project;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', AuditLog::class);

        $filters  = $request->only(['aktivitas', 'project_id', 'user_id', 'dari', 'sampai']);
        $logs     = $this->auditService->filteredLogs($filters);

        // Pakai nama $auditStats bukan $stats agar tidak konflik
        // dengan $stats yang di-share ViewServiceProvider ke sidebar
        $auditStats = $this->auditService->stats();

        $projects = Project::select('id', 'nama_proyek', 'kode_proyek')
            ->orderBy('nama_proyek')
            ->get();

        $activity = $this->auditService->recentActivity(8);

        // $stats dan $pending sudah di-share ViewServiceProvider — tidak perlu inject manual
        return view('audit.index', compact(
            'logs', 'filters', 'auditStats', 'projects', 'activity'
        ));
    }

    public function recent(Request $request): JsonResponse
    {
        $limit    = min((int) $request->input('limit', 15), 50);
        $activity = $this->auditService->recentActivity($limit);

        return response()->json([
            'data' => $activity->map(fn($log) => [
                'id'           => $log->id,
                'aktivitas'    => $log->aktivitas,
                'deskripsi'    => $log->deskripsi,
                'icon'         => $log->icon,
                'color'        => $log->color,
                'user'         => $log->user?->name ?? 'System',
                'project'      => $log->project?->nama_proyek,
                'project_kode' => $log->project?->kode_proyek,
                'created_at'   => $log->created_at->format('d M Y H:i'),
                'time_ago'     => $log->created_at->diffForHumans(),
            ]),
        ]);
    }

    public function project(Request $request, Project $project): JsonResponse
    {
        $this->authorize('view', $project);

        $logs = $this->auditService->projectActivity($project->id, 30);

        return response()->json([
            'data' => $logs->map(fn($log) => [
                'id'         => $log->id,
                'aktivitas'  => $log->aktivitas,
                'deskripsi'  => $log->deskripsi,
                'icon'       => $log->icon,
                'color'      => $log->color,
                'user'       => $log->user?->name ?? 'System',
                'created_at' => $log->created_at->format('d M Y H:i'),
                'time_ago'   => $log->created_at->diffForHumans(),
            ]),
        ]);
    }
}