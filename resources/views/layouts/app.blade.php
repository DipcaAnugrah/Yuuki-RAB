<!DOCTYPE html>
<html lang="id" id="htmlRoot">

<head>
    {{-- BLOCKING: set data-theme SEBELUM CSS diparse → zero flash dark↔light --}}
    <script>
        (function(){try{var t=localStorage.getItem('kp_theme');if(t==='dark')document.documentElement.setAttribute('data-theme','dark');else if(t==='light')document.documentElement.setAttribute('data-theme','light');}catch(e){}})();
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KonstruksiPro') — RAB Management System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fase2c.css') }}">

    @stack('styles')

    {{--
        ── CRITICAL INLINE CSS ──────────────────────────────────────────────
        Menyembunyikan semua .page SEBELUM CSS eksternal selesai dimuat.
        Tanpa ini, browser mem-paint semua div.page sebagai display:block
        (default HTML) selama CSS file masih loading → menyebabkan flash.
    --}}
    <style>.page{display:none!important}.page.active{display:block!important}</style>

    {{--
        ── ANTI-FLASH: Server-side rendered style ───────────────────────────
        PHP langsung menginjeksi <style> statis ke HTML — jauh lebih cepat
        daripada createElement di JS karena tidak ada jeda apapun antara
        parse HTML dan style berlaku. Browser menerapkan style ini sebelum
        paint pertama, sehingga flash ke Dashboard tidak pernah terjadi.
        Style ini dihapus oleh init.js setelah DOM sudah sinkron.
    --}}
    @php
        $antiFlashPages = ['termin', 'gantt', 'budget', 'settings'];
        $antiFlashPage  = request()->query('page');
        $antiFlashActive = in_array($antiFlashPage, $antiFlashPages) ? $antiFlashPage : null;
    @endphp
    @if($antiFlashActive)
    <style id="kp-anti-flash">.page{display:none!important}#page-{{ $antiFlashActive }}{display:block!important}</style>
    @endif
</head>

<body class="role-{{ auth()->user()->role ?? 'guest' }}" id="appBody">

    <div class="sidebar-overlay" onclick="document.querySelector('.sidebar').classList.remove('mobile-open')"></div>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-box">
            <div class="spinner"></div>
            <div class="loading-txt" id="loadingTxt">Memuat data...</div>
        </div>
    </div>

    <div class="toast-stack" id="toastStack"></div>

    {{-- Modal: Project Detail --}}
    <div class="modal-overlay" id="projModal" role="dialog" aria-modal="true">
        <div class="modal">
            <div class="modal-hd">
                <div class="modal-title" id="projModalTitle">Detail Proyek</div>
                <button class="modal-close" onclick="closeModal('projModal')" aria-label="Tutup">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>
            <div class="modal-body" id="projModalBody"></div>
        </div>
    </div>

    {{-- Modal: KPI --}}
    <div class="modal-overlay" id="kpiModal" role="dialog" aria-modal="true">
        <div class="modal">
            <div class="modal-hd">
                <div class="modal-title" id="kpiModalTitle">Detail</div>
                <button class="modal-close" onclick="closeModal('kpiModal')" aria-label="Tutup">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>
            <div class="modal-body" id="kpiModalBody"></div>
        </div>
    </div>

    {{-- Drilldown: Approval --}}
    <div class="drilldown" id="dd-approval" role="dialog" aria-modal="true">
        <div class="dd-topbar">
            <button class="back-btn" onclick="closeDrilldown('approval')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="15 18 9 12 15 6" />
                </svg>
                Kembali
            </button>
            <span style="font-family:var(--ff-head);font-size:15px;font-weight:700;color:var(--tx)">
                Semua Permintaan Persetujuan
            </span>
            <a href="/approvals" style="margin-left:auto;font-size:12px;color:var(--brand);text-decoration:none">
                Lihat Semua →
            </a>
        </div>
        <div class="dd-body" id="dd-approval-body">
            <div style="padding:24px;text-align:center;color:var(--tx4);font-size:12px">Memuat...</div>
        </div>
    </div>

    {{-- Drilldown: Project --}}
    <div class="drilldown" id="dd-project" role="dialog" aria-modal="true">
        <div class="dd-topbar">
            <button class="back-btn" onclick="closeDrilldown('project')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="15 18 9 12 15 6" />
                </svg>
                Kembali
            </button>
            <span style="font-family:var(--ff-head);font-size:15px;font-weight:700;color:var(--tx)"
                id="ddProjTitle">Detail Proyek</span>
        </div>
        <div class="dd-body" id="dd-project-body"></div>
    </div>

    @include('components.sidebar')
    <script>
        // BLOCKING: restore sidebar scroll SEGERA setelah sidebar dirender
        // Jauh lebih cepat dari DOMContentLoaded → zero flash logo sidebar
        (function(){try{var s=sessionStorage.getItem('kp_sidebar_scroll');if(s){var el=document.querySelector('.sidebar');if(el)el.scrollTop=parseInt(s,10)||0;}}catch(e){}})();
    </script>

    <div class="main">
        @include('components.topbar')
        @yield('content')
        {{-- JS-only pages: selalu ada di DOM semua halaman agar nav-router tidak perlu redirect --}}
        @include('partials.js-only-pages')
    </div>

    {{-- ══════════════════════════════════════════════
    INJECT KP_DATA
    Semua transformasi dilakukan di PHP (bukan di dalam @json())
    untuk menghindari konflik Blade parser dengan arrow function + array
    ══════════════════════════════════════════════ --}}
    @php
        // ── Safety: pastikan semua variabel adalah Collection ──────────
        $kpRecent = (isset($recent) && is_iterable($recent)) ? collect($recent) : collect();
        $kpPending = (isset($pending) && is_iterable($pending)) ? collect($pending) : collect();
        $kpActivity = (isset($activity) && is_iterable($activity)) ? collect($activity) : collect();
        $kpStats = (isset($stats) && is_array($stats)) ? $stats : [];

        // ── Transform projects ─────────────────────────────────────────
        $kpProjectsArr = [];
        foreach ($kpRecent as $p) {
            $kpProjectsArr[] = [
                'id' => $p->id,
                'kode_proyek' => $p->kode_proyek,
                'nama_proyek' => $p->nama_proyek,
                'project_manager' => $p->project_manager,
                'tipe_pekerjaan' => $p->tipe_pekerjaan,
                'status' => $p->status,
                'progress' => (int) $p->progress,
                'nilai_kontrak' => (float) $p->nilai_kontrak,
                'total_realisasi' => (float) ($p->total_realisasi ?? 0),
                'lokasi' => $p->lokasi,
                'client' => $p->client,
                'retensi_pct' => (int) $p->retensi_pct,
                'durasi_hari' => $p->durasi_hari,
                'tanggal_mulai_fmt' => optional($p->tanggal_mulai)->format('M Y'),
                'tanggal_selesai_fmt' => optional($p->tanggal_selesai)->format('M Y'),
            ];
        }

        // ── Transform approvals ────────────────────────────────────────
        $kpApprovalsArr = [];
        foreach ($kpPending as $a) {
            $kpApprovalsArr[] = [
                'id' => $a->id,
                'jenis' => $a->jenis,
                'judul' => $a->judul,
                'deskripsi' => $a->deskripsi,
                'status' => $a->status,
                'project' => optional($a->project)->nama_proyek,
                'requester' => optional($a->requester)->name,
                'waiting' => $a->waiting_duration,
            ];
        }

        // ── Transform activity ─────────────────────────────────────────
        $kpActivityArr = [];
        foreach ($kpActivity as $log) {
            $kpActivityArr[] = [
                'id' => $log->id,
                'icon' => $log->icon,
                'color' => $log->color,
                'deskripsi' => $log->deskripsi,
                'user' => optional($log->user)->name ?? 'System',
                'project' => optional($log->project)->kode_proyek,
                'time_ago' => $log->created_at->diffForHumans(),
            ];
        }

        // ── Stats merge ────────────────────────────────────────────────
        $kpStatsArr = array_merge([
            'total' => 0,
            'running' => 0,
            'planning' => 0,
            'completed' => 0,
            'total_kontrak' => 0,
            'pending_approvals' => 0,
        ], $kpStats, [
            'pending_approvals' => $kpPending->count(),
        ]);

        // ── Current project context ────────────────────────────────────
        $kpCurrentProject = null;
        if (isset($project) && $project) {
            $kpCurrentProject = [
                'id' => $project->id,
                'kode_proyek' => $project->kode_proyek,
                'nama_proyek' => $project->nama_proyek,
            ];
        }
    @endphp

    <script>
        window.KP_USER = {
            id: {{ auth()->id() }},
            name: @json(auth()->user()->name),
            email: @json(auth()->user()->email),
            role: @json(auth()->user()->role),
            initials: @json(auth()->user()->initials()),
            rolePillLabel: @json(auth()->user()->rolePillLabel()),
            loginAt: {{ time() * 1000 }},
        };
        window.KP_LOGOUT_URL = @json(route('logout'));
        window.KP_CSRF = @json(csrf_token());
        window.KP_ACTIVE_PAGE = @json($activePage ?? 'dashboard');

        // Semua array sudah di-build di PHP — tinggal json_encode
        window.KP_DATA = {
            projects: {!! json_encode(array_values($kpProjectsArr)) !!},
            approvals: {!! json_encode(array_values($kpApprovalsArr)) !!},
            stats: {!! json_encode($kpStatsArr) !!},
            activity: {!! json_encode(array_values($kpActivityArr)) !!},
        };

        @if($kpCurrentProject)
            window.KP_CURRENT_PROJECT = {!! json_encode($kpCurrentProject) !!};
        @endif
    </script>

    <script src="{{ asset('js/data.js') }}"></script>
    <script src="{{ asset('js/render.js') }}"></script>
    <script src="{{ asset('js/charts.js') }}"></script>
    <script src="{{ asset('js/ui.js') }}"></script>
    <script src="{{ asset('js/modal.js') }}"></script>
    <script src="{{ asset('js/auth.js') }}"></script>
    <script src="{{ asset('js/init.js') }}"></script>
    <script src="{{ asset('js/app-laravel.js') }}"></script>
    <script src="{{ asset('js/modules/data-bridge.js') }}"></script>
    <script src="{{ asset('js/modules/nav-router.js') }}"></script>
    <script src="{{ asset('js/modules/boq-router.js') }}"></script>
    <script src="{{ asset('js/modules/approval.js') }}"></script>
    <script src="{{ asset('js/modules/audit-widget.js') }}"></script>

    @stack('scripts')
</body>

</html>