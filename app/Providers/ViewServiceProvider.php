<?php

namespace App\Providers;

use App\Models\Approval;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (!Auth::check()) return;

            $data = $view->getData();

            // ── $stats: untuk sidebar badge "Proyek Berjalan" ────────
            if (!isset($data['stats'])) {
                // Cache array plain (bukan Eloquent) — aman untuk serialize
                $stats = cache()->remember(
                    'kp_stats_' . Auth::id(),
                    now()->addSeconds(30),
                    fn() => [
                        'total'          => (int) Project::count(),
                        'running'        => (int) Project::where('status', 'running')->count(),
                        'planning'       => (int) Project::where('status', 'planning')->count(),
                        'completed'      => (int) Project::where('status', 'completed')->count(),
                        'cancelled'      => (int) Project::where('status', 'cancelled')->count(),
                        'total_kontrak'  => (float) Project::sum('nilai_kontrak'),
                        'avg_progress'   => (float) Project::avg('progress'),
                        'total_boq_item' => 0,
                        'total_versions' => 0,
                    ]
                );
                $view->with('stats', $stats);
            }

            // ── $pending: untuk sidebar badge approval ───────────────
            // JANGAN cache Eloquent Collection — cache ID list saja, lalu query ulang
            if (!isset($data['pending'])) {
                $pendingIds = cache()->remember(
                    'kp_pending_ids_' . Auth::id(),
                    now()->addSeconds(15), // pendek karena real-time
                    fn() => Approval::where('status', 'pending')
                        ->orderBy('created_at')
                        ->pluck('id')
                        ->toArray()
                );

                // Query ulang dengan relasi — tidak di-cache agar relasi fresh
                $pending = Approval::with([
                        'project:id,nama_proyek,kode_proyek',
                        'requester:id,name',
                        'version:id,version_number',
                    ])
                    ->whereIn('id', $pendingIds)
                    ->orderBy('created_at')
                    ->get();

                $view->with('pending', $pending);
            }

            // ── $activity: tidak di-cache, tapi juga tidak wajib ada ─
            // Jangan inject $activity dari sini — biarkan controller yang handle
            // Kalau tidak ada, app.blade.php sudah null-safe dengan $kpActivity = collect()
        });
    }
}
