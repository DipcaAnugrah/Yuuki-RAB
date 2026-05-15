{{-- components/topbar.blade.php — Phase 2C --}}
@php $user = auth()->user(); @endphp

<header class="topbar">

    {{-- Mobile menu --}}
    <button class="tb-btn icon mobile-menu-btn"
        onclick="document.querySelector('.sidebar').classList.toggle('mobile-open')"
        aria-label="Menu" style="display:none">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="6" x2="21" y2="6"/>
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
    </button>

    {{-- Breadcrumb --}}
    <div class="topbar-breadcrumb" id="topbarBreadcrumb">
        <span>KonstruksiPro</span>
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="9 18 15 12 9 6"/>
        </svg>
        <span style="color:var(--brand)" id="topbarTitle">
            @php
            $path = request()->path();
            $title = match(true) {
                $path === 'dashboard'          => 'Dashboard',
                $path === 'dashboard/progress' => 'Progress Fisik',
                $path === 'dashboard/boq'      => 'BOQ / RAB',
                $path === 'projects'           => 'Manajemen Proyek',
                $path === 'projects/create'    => 'Tambah Proyek',
                str_ends_with($path, '/edit') => 'Edit Proyek',
                str_contains($path, '/boq')   => 'BOQ / RAB Detail',
                str_contains($path, '/versions') => 'Riwayat Revisi',
                $path === 'approvals'          => 'Approval',
                $path === 'audit'              => 'Audit Trail',
                str_contains($path, 'projects/') => 'Detail Proyek',
                default                        => 'Dashboard',
            };
            echo $title;
            @endphp
        </span>
        <span id="topbarRoleBadge"
            style="font-size:10px;font-weight:700;padding:2px 8px;border-radius:4px;margin-left:6px;
                   vertical-align:middle;display:inline-block">
        </span>
    </div>

    {{-- Search --}}
    <div class="search-box">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input type="text" placeholder="Cari proyek, PM..."
            id="searchInput"
            oninput="handleSearch(this.value)"
            aria-label="Cari">
    </div>

    {{-- Sync --}}
    <div class="sync-pill">
        <div class="sync-dot"></div>
        <span id="syncLabel">--:--</span>
    </div>

    {{-- Refresh --}}
    <button class="tb-btn icon" onclick="window.location.reload()" title="Refresh">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="23 4 23 10 17 10"/>
            <path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/>
        </svg>
    </button>

    {{-- Notifikasi --}}
    <div class="notif-wrap">
        <button class="tb-btn icon" onclick="openDrilldown('approval')" aria-label="Notifikasi">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 01-3.46 0"/>
            </svg>
        </button>
        <span class="notif-badge" id="notifBadge">
            {{ isset($pending) ? $pending->count() : 0 }}
        </span>
    </div>

    <div class="divv"></div>

    {{-- CTA sesuai role --}}
    @if($user->isAdmin())
    <a href="{{ route('projects.create') }}"
       class="btn-cta-primary admin-only"
       style="display:flex;align-items:center;gap:6px;text-decoration:none">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
             style="width:13px;height:13px">
            <path d="M12 5v14M5 12h14"/>
        </svg>
        Proyek Baru
    </a>

    @elseif($user->isManager())
    <button class="btn-cta-secondary manager-only"
        onclick="if(typeof showPage==='function') showPage('progress', document.getElementById('nav-progress'))">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
             style="width:13px;height:13px">
            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
        </svg>
        Update Progress
    </button>

    @else
    <a href="{{ route('approvals.index') }}"
       class="btn-cta-secondary staff-only"
       style="display:flex;align-items:center;gap:6px;text-decoration:none">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
             style="width:13px;height:13px">
            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
        </svg>
        Ajukan Request
    </a>
    @endif

</header>
