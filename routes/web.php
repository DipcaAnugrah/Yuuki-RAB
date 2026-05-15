<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BoqController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\RabVersionController;


Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware('auth')->group(function () {
    // Dashboard (Fase 1)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/progress', [DashboardController::class, 'progress'])
         ->name('dashboard.progress'); // semua role: staff input, admin/manager review
    Route::get('/dashboard/boq', [DashboardController::class, 'boq'])
         ->middleware('role:admin,manager,staff')->name('dashboard.boq');
    Route::get('/dashboard/audit', fn() => view('dashboard.index', ['activePage'=>'audit','user'=>auth()->user()]))
         ->middleware('role:admin')->name('dashboard.audit');
    Route::get('/dashboard/export', fn() => view('dashboard.index', ['activePage'=>'export','user'=>auth()->user()]))
         ->middleware('role:admin')->name('dashboard.export');

    // Projects (Fase 2A) ─────────────────────────────────
    Route::resource('projects', ProjectController::class);
    Route::prefix('projects')->name('projects.')->group(function () {
        Route::patch('{project}/progress', [ProjectController::class, 'updateProgress'])
             ->name('update-progress');
        Route::get('_/stats',  [ProjectController::class, 'stats'])->name('stats');
        Route::get('_/recent', [ProjectController::class, 'recent'])->name('recent');
    });

    // BOQ (Fase 2A) ──────────────────────────────────────
    Route::prefix('projects/{project}/boq')->name('boq.')->group(function () {
        Route::get('/',           [BoqController::class, 'index'])->name('index');
        Route::get('/summary',    [BoqController::class, 'summary'])->name('summary');
        Route::post('/batch-save',[BoqController::class, 'batchSave'])->name('batch-save');
        Route::post('/divisions', [BoqController::class, 'storeDivision'])->name('divisions.store');
    });
    Route::prefix('boq')->name('boq.')->group(function () {
        Route::put('divisions/{division}',        [BoqController::class, 'updateDivision'])->name('divisions.update');
        Route::delete('divisions/{division}',     [BoqController::class, 'destroyDivision'])->name('divisions.destroy');
        Route::post('divisions/{division}/items', [BoqController::class, 'storeItem'])->name('items.store');
        Route::put('items/{item}',                [BoqController::class, 'updateItem'])->name('items.update');
        Route::delete('items/{item}',             [BoqController::class, 'destroyItem'])->name('items.destroy');
    });

     // ── RAB Versioning ────────────────────────────────────────────
    Route::prefix('projects/{project}/versions')->name('projects.versions.')->group(function () {
        Route::get('/',       [RabVersionController::class, 'index'])   ->name('index');
        Route::post('/',      [RabVersionController::class, 'store'])   ->name('store');
        Route::get('/compare',[RabVersionController::class, 'compare']) ->name('compare');

        Route::prefix('{version}')->group(function () {
            Route::post('/lock',    [RabVersionController::class, 'lock'])   ->name('lock');
            Route::post('/unlock',  [RabVersionController::class, 'unlock']) ->name('unlock')
                 ->middleware('role:admin');
            Route::post('/restore', [RabVersionController::class, 'restore'])->name('restore');
        });
    });

    // ── Approvals ─────────────────────────────────────────────────
    Route::prefix('approvals')->name('approvals.')->group(function () {
        Route::get('/',           [ApprovalController::class, 'index'])  ->name('index');
        Route::get('/pending',    [ApprovalController::class, 'pending'])->name('pending'); // AJAX
        Route::get('/stats',      [ApprovalController::class, 'stats'])  ->name('stats');  // AJAX

        Route::post('/{approval}/approve', [ApprovalController::class, 'approve'])->name('approve');
        Route::post('/{approval}/reject',  [ApprovalController::class, 'reject']) ->name('reject');
    });

    // Ajukan approval dari halaman proyek
    Route::post('/projects/{project}/approvals', [ApprovalController::class, 'store'])
         ->name('projects.approvals.store');

    // ── Audit Trail ───────────────────────────────────────────────
    Route::prefix('audit')->name('audit.')->middleware('role:admin')->group(function () {
        Route::get('/',       [AuditController::class, 'index'])  ->name('index');
        Route::get('/recent', [AuditController::class, 'recent']) ->name('recent'); // AJAX
    });

    // Audit per proyek (semua role bisa lihat milik proyek mereka)
    Route::get('/projects/{project}/audit', [AuditController::class, 'project'])
         ->name('projects.audit');
});

require __DIR__.'/auth.php';