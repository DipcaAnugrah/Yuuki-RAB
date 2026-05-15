<?php

namespace App\Http\Controllers;

use App\Http\Requests\BoqDivisionRequest;
use App\Http\Requests\BoqItemRequest;
use App\Models\BoqDivision;
use App\Models\BoqItem;
use App\Models\Project;
use App\Services\BoqService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BoqController extends Controller
{
    public function __construct(
        private readonly BoqService $service
    ) {}

    /**
     * GET /projects/{project}/boq
     * Halaman BOQ proyek
     */
    public function index(Project $project): View
    {
        $this->authorize('view', $project);

        $divisions = $this->service->getDivisionsWithItems($project);
        $summary   = $this->service->projectSummary($project);

        return view('boq.index', compact('project', 'divisions', 'summary'));
    }

    // ── Division CRUD ─────────────────────────────────────────────

    /**
     * POST /projects/{project}/boq/divisions
     */
    public function storeDivision(BoqDivisionRequest $request, Project $project): JsonResponse
    {
        $this->authorize('update', $project);

        $data = array_merge($request->validated(), ['project_id' => $project->id]);
        $division = $this->service->createDivision($data);

        return response()->json([
            'success'  => true,
            'division' => $this->divisionResource($division),
            'message'  => 'Divisi berhasil ditambahkan.',
        ], 201);
    }

    /**
     * PUT /boq/divisions/{division}
     */
    public function updateDivision(BoqDivisionRequest $request, BoqDivision $division): JsonResponse
    {
        $this->authorize('update', $division->project);

        $updated = $this->service->updateDivision($division, $request->validated());

        return response()->json([
            'success'  => true,
            'division' => $this->divisionResource($updated),
            'message'  => 'Divisi berhasil diperbarui.',
        ]);
    }

    /**
     * DELETE /boq/divisions/{division}
     */
    public function destroyDivision(BoqDivision $division): JsonResponse
    {
        $this->authorize('update', $division->project);

        $this->service->deleteDivision($division);

        return response()->json([
            'success' => true,
            'message' => 'Divisi dan semua itemnya berhasil dihapus.',
        ]);
    }

    // ── Item CRUD ─────────────────────────────────────────────────

    /**
     * POST /boq/divisions/{division}/items
     */
    public function storeItem(BoqItemRequest $request, BoqDivision $division): JsonResponse
    {
        $this->authorize('update', $division->project);

        $data = array_merge($request->validated(), ['division_id' => $division->id]);
        $item = $this->service->createItem($data);

        return response()->json([
            'success' => true,
            'item'    => $this->itemResource($item),
            'message' => 'Item berhasil ditambahkan.',
        ], 201);
    }

    /**
     * PUT /boq/items/{item}
     */
    public function updateItem(BoqItemRequest $request, BoqItem $item): JsonResponse
    {
        $this->authorize('update', $item->division->project);

        $updated = $this->service->updateItem($item, $request->validated());

        return response()->json([
            'success' => true,
            'item'    => $this->itemResource($updated),
            'message' => 'Item berhasil diperbarui.',
        ]);
    }

    /**
     * DELETE /boq/items/{item}
     */
    public function destroyItem(BoqItem $item): JsonResponse
    {
        $this->authorize('update', $item->division->project);

        $this->service->deleteItem($item);

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil dihapus.',
        ]);
    }

    /**
     * POST /projects/{project}/boq/batch-save
     * Simpan seluruh tabel BOQ sekaligus (bulk save dari frontend)
     */
    public function batchSave(Request $request, Project $project): JsonResponse
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'division_id'      => ['required', 'exists:boq_divisions,id'],
            'items'            => ['required', 'array'],
            'items.*.id'       => ['nullable', 'exists:boq_items,id'],
            'items.*.nama_item'=> ['required', 'string', 'max:255'],
            'items.*.volume'   => ['required', 'numeric', 'min:0'],
            'items.*.satuan'   => ['required', 'string', 'max:20'],
            'items.*.harga_satuan' => ['required', 'numeric', 'min:0'],
            'items.*.realisasi'=> ['nullable', 'numeric', 'min:0'],
            'items.*.keterangan'=> ['nullable', 'string', 'max:1000'],
        ]);

        $this->service->batchSaveItems($validated['division_id'], $validated['items']);
        $summary = $this->service->projectSummary($project);

        return response()->json([
            'success' => true,
            'summary' => $summary,
            'message' => 'BOQ berhasil disimpan.',
        ]);
    }

    /**
     * GET /projects/{project}/boq/summary (AJAX)
     */
    public function summary(Project $project): JsonResponse
    {
        $this->authorize('view', $project);

        return response()->json($this->service->projectSummary($project));
    }

    // ── Helpers ───────────────────────────────────────────────────

    private function divisionResource(BoqDivision $d): array
    {
        return [
            'id'          => $d->id,
            'project_id'  => $d->project_id,
            'nama_divisi' => $d->nama_divisi,
            'urutan'      => $d->urutan,
        ];
    }

    private function itemResource(BoqItem $i): array
    {
        return [
            'id'           => $i->id,
            'division_id'  => $i->division_id,
            'kode_item'    => $i->kode_item,
            'nama_item'    => $i->nama_item,
            'volume'       => (float) $i->volume,
            'satuan'       => $i->satuan,
            'harga_satuan' => (float) $i->harga_satuan,
            'subtotal'     => (float) $i->subtotal,
            'realisasi'    => (float) $i->realisasi,
            'keterangan'   => $i->keterangan,
            'urutan'       => $i->urutan,
        ];
    }
}
