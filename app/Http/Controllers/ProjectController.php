<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    use AuthorizesRequests;
    public function __construct(
        private readonly ProjectService $service
    ) {}

    /**
     * GET /projects
     * Halaman list proyek
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Project::class);

        $filters  = $request->only(['search', 'status', 'sort', 'dir']);
        $projects = $this->service->list($filters, 12);
        $stats    = $this->service->dashboardStats();

        return view('projects.index', compact('projects', 'filters', 'stats'));
    }

    /**
     * GET /projects/create
     * Form wizard buat proyek baru
     */
    public function create(): View
    {
        $this->authorize('create', Project::class);

        return view('projects.create', [
            'statusOptions' => Project::statusOptions(),
            'tipeOptions'   => Project::tipeOptions(),
        ]);
    }

    /**
     * POST /projects
     * Simpan proyek baru
     */
    public function store(ProjectRequest $request): RedirectResponse
    {
        $this->authorize('create', Project::class);

        $project = $this->service->create($request->validated(), $request->user());

        return redirect()
            ->route('projects.show', $project)
            ->with('success', "Proyek \"{$project->nama_proyek}\" berhasil dibuat dengan kode {$project->kode_proyek}.");
    }

    /**
     * GET /projects/{project}
     * Detail proyek + BOQ summary
     */
    public function show(Project $project): View
    {
        $this->authorize('view', $project);

        $project->load(['divisions.items', 'creator:id,name']);

        return view('projects.show', compact('project'));
    }

    /**
     * GET /projects/{project}/edit
     * Form edit proyek
     */
    public function edit(Project $project): View
    {
        $this->authorize('update', $project);

        return view('projects.edit', [
            'project'       => $project,
            'statusOptions' => Project::statusOptions(),
            'tipeOptions'   => Project::tipeOptions(),
        ]);
    }

    /**
     * PUT /projects/{project}
     * Update proyek
     */
    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $this->service->update($project, $request->validated());

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    /**
     * DELETE /projects/{project}
     * Soft delete proyek
     */
    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);

        $name = $project->nama_proyek;
        $this->service->delete($project);

        return redirect()
            ->route('projects.index')
            ->with('success', "Proyek \"{$name}\" berhasil dihapus.");
    }

    // ── AJAX Endpoints ─────────────────────────────────────────────

    /**
     * PATCH /projects/{project}/progress
     * Update progress proyek (AJAX)
     */
    public function updateProgress(Request $request, Project $project): JsonResponse
    {
        $this->authorize('updateProgress', $project);

        $validated = $request->validate([
            'progress' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $updated = $this->service->updateProgress($project, $validated['progress']);

        return response()->json([
            'success'  => true,
            'progress' => $updated->progress,
            'status'   => $updated->status,
            'message'  => 'Progress berhasil diperbarui.',
        ]);
    }

    /**
     * GET /projects/stats (AJAX)
     * Dashboard stats widget
     */
    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', Project::class);

        return response()->json($this->service->dashboardStats());
    }

    /**
     * GET /projects/recent (AJAX)
     */
    public function recent(): JsonResponse
    {
        $this->authorize('viewAny', Project::class);

        $projects = $this->service->recentProjects(5)->map(fn ($p) => [
            'id'           => $p->id,
            'kode_proyek'  => $p->kode_proyek,
            'nama_proyek'  => $p->nama_proyek,
            'client'       => $p->client,
            'status'       => $p->status,
            'status_label' => $p->status_label,
            'status_class' => $p->status_class,
            'progress'     => $p->progress,
            'nilai_kontrak'=> $p->nilai_kontrak,
        ]);

        return response()->json(['data' => $projects]);
    }
}
