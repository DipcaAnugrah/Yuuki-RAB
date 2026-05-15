<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Models\Project;
use App\Services\ApprovalService;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function __construct(
        private readonly ApprovalService $approvalService,
        private readonly ProjectService  $projectService,
    ) {}

    /**
     * GET /approvals
     * Admin & Manager: semua approval + aksi review.
     * Staff: hanya approval milik sendiri, tanpa tombol approve/reject.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Approval::class);

        $user    = auth()->user();
        $filters = $request->only(['status', 'jenis', 'project_id']);

        if ($user->isStaff()) {
            // Staff: hanya approval miliknya + stats miliknya
            $approvals = $this->approvalService->myApprovals($user->id, $filters);
            $apprStats = $this->approvalService->myStats($user->id);
        } else {
            // Admin & Manager: semua approval
            $approvals = $this->approvalService->allApprovals($filters);
            $apprStats = $this->approvalService->dashboardStats();
        }

        $stats   = $this->projectService->dashboardStats();
        $pending = $user->isStaff()
            ? $this->approvalService->pendingApprovals()  // untuk sidebar badge
            : $this->approvalService->pendingApprovals();

        return view('approvals.index', compact(
            'approvals', 'filters', 'apprStats', 'stats', 'pending'
        ));
    }

    /**
     * GET /approvals/pending (AJAX — untuk drilldown panel)
     */
    public function pending(Request $request): JsonResponse
    {
        $projectId = $request->integer('project_id') ?: null;
        $items     = $this->approvalService->pendingApprovals($projectId);

        return response()->json([
            'data'  => $items->map(fn($a) => [
                'id'           => $a->id,
                'jenis'        => $a->jenis,
                'judul'        => $a->judul,
                'deskripsi'    => $a->deskripsi,
                'status'       => $a->status,
                'status_label' => $a->status_label,
                'status_class' => $a->status_class,
                'project'      => $a->project?->nama_proyek,
                'project_kode' => $a->project?->kode_proyek,
                'requester'    => $a->requester?->name,
                'version'      => $a->version?->version_number,
                'waiting'      => $a->waiting_duration,
                'created_at'   => $a->created_at->format('d M Y H:i'),
            ]),
            'total' => $items->count(),
        ]);
    }

    /**
     * POST /projects/{project}/approvals
     * Semua role bisa mengajukan approval.
     */
    public function store(Request $request, Project $project): JsonResponse
    {
        $this->authorize('create', Approval::class);

        $validated = $request->validate([
            'jenis'      => ['required', 'string', 'max:60'],
            'judul'      => ['required', 'string', 'max:255'],
            'deskripsi'  => ['nullable', 'string', 'max:1000'],
            'version_id' => ['nullable', 'exists:rab_versions,id'],
        ]);

        try {
            $version  = isset($validated['version_id'])
                ? \App\Models\RabVersion::find($validated['version_id'])
                : null;

            $approval = $this->approvalService->request(
                $project,
                $validated['jenis'],
                $validated['judul'],
                $validated['deskripsi'] ?? '',
                $version,
            );

            return response()->json([
                'success' => true,
                'id'      => $approval->id,
                'message' => 'Approval berhasil diajukan.',
            ], 201);
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * POST /approvals/{approval}/approve
     * Hanya admin & manager.
     */
    public function approve(Request $request, Approval $approval): JsonResponse
    {
        $this->authorize('review', $approval);

        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->approvalService->approve($approval, $validated['catatan'] ?? '');
            return response()->json([
                'success' => true,
                'message' => "Approval \"{$approval->judul}\" berhasil disetujui.",
            ]);
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * POST /approvals/{approval}/reject
     * Hanya admin & manager.
     */
    public function reject(Request $request, Approval $approval): JsonResponse
    {
        $this->authorize('review', $approval);

        $validated = $request->validate([
            'catatan' => ['required', 'string', 'max:500'],
        ]);

        try {
            $this->approvalService->reject($approval, $validated['catatan']);
            return response()->json([
                'success' => true,
                'message' => "Approval \"{$approval->judul}\" ditolak.",
            ]);
        } catch (\RuntimeException|\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * GET /approvals/stats (AJAX)
     */
    public function stats(): JsonResponse
    {
        $user = auth()->user();
        $data = $user->isStaff()
            ? $this->approvalService->myStats($user->id)
            : $this->approvalService->dashboardStats();

        return response()->json($data);
    }
}