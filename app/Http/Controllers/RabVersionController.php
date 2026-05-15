<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Project;
use App\Models\RabVersion;
use App\Services\AuditService;
use App\Services\RabVersionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RabVersionController extends Controller
{
    public function __construct(
        private readonly RabVersionService $versionService,
        private readonly AuditService      $auditService,
    ) {}

    /**
     * GET /projects/{project}/versions
     * Halaman history revisi
     */
    public function index(Project $project): View
    {
        $this->authorize('view', $project);

        $versions = $this->versionService->getAllVersions($project);
        $active   = $versions->firstWhere('is_active', true);
        $activity = $this->auditService->projectActivity($project->id, 15);

        return view('versions.index', compact('project', 'versions', 'active', 'activity'));
    }

    /**
     * POST /projects/{project}/versions
     * Buat revisi baru (clone dari versi aktif)
     */
    public function store(Request $request, Project $project): JsonResponse
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'catatan_revisi' => ['required', 'string', 'max:500'],
            'major_bump'     => ['boolean'],
        ]);

        // Cek apakah versi aktif terkunci — jika ya, boleh buat revisi
        $activeVersion = $this->versionService->getActiveVersion($project);
        if ($activeVersion && !$activeVersion->is_locked) {
            return response()->json([
                'success' => false,
                'message' => 'Kunci versi aktif terlebih dahulu sebelum membuat revisi baru.',
            ], 422);
        }

        $version = $this->versionService->createRevision(
            $project,
            $validated['catatan_revisi'],
            (bool) ($validated['major_bump'] ?? false),
        );

        return response()->json([
            'success' => true,
            'version' => [
                'id'             => $version->id,
                'version_number' => $version->version_number,
                'catatan_revisi' => $version->catatan_revisi,
                'is_active'      => $version->is_active,
                'is_locked'      => $version->is_locked,
            ],
            'message' => "Revisi {$version->version_number} berhasil dibuat.",
        ]);
    }

    /**
     * POST /projects/{project}/versions/{version}/lock
     * Lock baseline
     */
    public function lock(Request $request, Project $project, RabVersion $version): JsonResponse
    {
        $this->authorize('update', $project);

        if ($version->project_id !== $project->id) abort(404);

        try {
            $locked = $this->versionService->lockBaseline($version);
            return response()->json([
                'success'   => true,
                'locked_at' => $locked->locked_at->format('d M Y H:i'),
                'message'   => "Baseline {$version->version_number} berhasil dikunci.",
            ]);
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * POST /projects/{project}/versions/{version}/unlock
     * Unlock baseline (admin only)
     */
    public function unlock(Request $request, Project $project, RabVersion $version): JsonResponse
    {
        $this->authorize('delete', $project); // admin only

        if ($version->project_id !== $project->id) abort(404);

        $unlocked = $this->versionService->unlockBaseline($version);

        return response()->json([
            'success' => true,
            'message' => "Kunci baseline {$version->version_number} berhasil dibuka.",
        ]);
    }

    /**
     * POST /projects/{project}/versions/{version}/restore
     * Restore versi lama
     */
    public function restore(Request $request, Project $project, RabVersion $version): JsonResponse
    {
        $this->authorize('update', $project);

        if ($version->project_id !== $project->id) abort(404);
        if ($version->is_active) {
            return response()->json(['success' => false, 'message' => 'Tidak bisa restore versi yang sedang aktif.'], 422);
        }

        $validated = $request->validate([
            'catatan' => ['required', 'string', 'max:500'],
        ]);

        $restored = $this->versionService->restoreVersion($version, $validated['catatan']);

        return response()->json([
            'success'        => true,
            'new_version'    => $restored->version_number,
            'message'        => "Versi {$version->version_number} berhasil di-restore sebagai {$restored->version_number}.",
            'redirect'       => route('projects.versions.index', $project),
        ]);
    }

    /**
     * GET /projects/{project}/versions/compare?a=1&b=2
     * Compare dua versi
     */
    public function compare(Request $request, Project $project): View|JsonResponse
    {
        $this->authorize('view', $project);

        $versionA = RabVersion::findOrFail($request->input('a'));
        $versionB = RabVersion::findOrFail($request->input('b'));

        if ($versionA->project_id !== $project->id || $versionB->project_id !== $project->id) {
            abort(404);
        }

        $comparison = $this->versionService->compareVersions($versionA, $versionB);

        if ($request->wantsJson()) {
            return response()->json($comparison);
        }

        return view('versions.compare', compact('project', 'comparison'));
    }
}
