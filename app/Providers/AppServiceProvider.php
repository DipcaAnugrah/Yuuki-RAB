<?php

namespace App\Providers;

use App\Models\Approval;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Share ke semua view — hanya jika user sudah login
        View::composer('*', function ($view) {
            if (!Auth::check()) return;

            // $stats untuk sidebar badge "Proyek Berjalan"
            if (!isset($view->getData()['stats'])) {
                $stats = cache()->remember(
                    'dashboard_stats_' . Auth::id(),
                    now()->addSeconds(30),
                    fn() => [
                        'total'          => Project::count(),
                        'running'        => Project::where('status', 'running')->count(),
                        'planning'       => Project::where('status', 'planning')->count(),
                        'completed'      => Project::where('status', 'completed')->count(),
                        'total_kontrak'  => (float) Project::sum('nilai_kontrak'),
                        'total_boq_item' => 0,
                        'avg_progress'   => 0,
                        'total_versions' => 0,
                    ]
                );
                $view->with('stats', $stats);
            }

            // $pending untuk sidebar badge approval dan notif badge
            if (!isset($view->getData()['pending'])) {
                $pending = cache()->remember(
                    'pending_approvals_' . Auth::id(),
                    now()->addSeconds(30),
                    fn() => Approval::with([
                            'project:id,nama_proyek,kode_proyek',
                            'requester:id,name',
                            'version:id,version_number',
                        ])
                        ->where('status', 'pending')
                        ->orderBy('created_at')
                        ->get()
                );
                $view->with('pending', $pending);
            }
        });
    }
}
