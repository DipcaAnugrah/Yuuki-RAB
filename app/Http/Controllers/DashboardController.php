<?php

namespace App\Http\Controllers;

use App\Services\ApprovalService;
use App\Services\AuditService;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ProjectService  $projectService,
        private readonly ApprovalService $approvalService,
        private readonly AuditService    $auditService,
    ) {}

    /**
     * Dashboard utama — inject semua data real ke JS.
     *
     * Query param ?page=<id> dikirim oleh nav-router.js saat user berpindah
     * dari halaman Proyek / Approval / Audit ke halaman JS-only (termin, gantt,
     * budget, settings). Dengan membaca param ini dan meneruskannya sebagai
     * $activePage, Blade langsung me-render page yang benar sebagai active —
     * tidak perlu JS untuk switch halaman setelah render.
     */
    public function index(Request $request): View
    {
        $user     = Auth::user();
        $stats    = $this->projectService->dashboardStats();
        $recent   = $this->projectService->recentProjects(8);
        $pending  = $this->approvalService->pendingApprovals();
        $activity = $this->auditService->recentActivity(8);

        // Whitelist halaman JS-only yang diizinkan di-render langsung
        $jsOnlyPages = ['termin', 'gantt', 'budget', 'settings'];
        $activePage  = in_array($request->query('page'), $jsOnlyPages)
                     ? $request->query('page')
                     : 'dashboard';

        return view('dashboard.index', compact(
            'user', 'stats', 'recent', 'pending', 'activity', 'activePage'
        ));
    }

    public function progress(): View
    {
        $user    = Auth::user();
        $stats   = $this->projectService->dashboardStats();
        $recent  = $this->projectService->recentProjects(8);
        $pending = $this->approvalService->pendingApprovals();
        $activity= $this->auditService->recentActivity(8);

        return view('dashboard.index', [
            'user'       => $user,
            'stats'      => $stats,
            'recent'     => $recent,
            'pending'    => $pending,
            'activity'   => $activity,
            'activePage' => 'progress',
            'isStaff'    => $user->isStaff(),
        ]);
    }

    public function boq(): View
    {
        $user    = Auth::user();
        $stats   = $this->projectService->dashboardStats();
        $recent  = $this->projectService->recentProjects(8);
        $pending = $this->approvalService->pendingApprovals();
        $activity= $this->auditService->recentActivity(8);

        return view('dashboard.index', [
            'user'       => $user,
            'stats'      => $stats,
            'recent'     => $recent,
            'pending'    => $pending,
            'activity'   => $activity,
            'activePage' => 'boq',
        ]);
    }

    /**
     * AJAX: stats untuk widget (dipanggil oleh app-laravel.js)
     */
    public function stats(): JsonResponse
    {
        return response()->json($this->projectService->dashboardStats());
    }
}