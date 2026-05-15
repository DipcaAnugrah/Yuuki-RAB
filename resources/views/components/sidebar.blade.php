{{-- components/sidebar.blade.php — Phase 2C Fixed --}}
@php
$user = auth()->user();

// Ambil path tanpa leading slash, lowercase
$path = trim(request()->path(), '/');

// Helper: cek apakah path cocok dengan prefix tertentu
// Menggunakan exact match atau startsWith yang aman
$isActive = function(string ...$prefixes) use ($path): bool {
    foreach ($prefixes as $prefix) {
        $prefix = trim($prefix, '/');
        if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
            return true;
        }
    }
    return false;
};

// $stats mungkin tidak ada di semua controller — default ke array kosong
$stats = $stats ?? [];
@endphp

<aside class="sidebar" role="navigation" aria-label="Menu Utama">

    {{-- Logo --}}
    <div class="sidebar-logo">
        <div class="logo-mark">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="12 2 22 8 22 16 12 22 2 16 2 8"/>
                    <line x1="12" y1="2" x2="12" y2="22"/>
                    <line x1="2" y1="8" x2="22" y2="8"/>
                    <line x1="2" y1="16" x2="22" y2="16"/>
                </svg>
            </div>
            <div>
                <div class="logo-name">KonstruksiPro</div>
                <div class="logo-ver">RAB Management V6</div>
            </div>
        </div>
    </div>

    {{-- Role Indicator --}}
    @php
    $roleStyle = match($user->role) {
        'admin'   => 'background:rgba(124,86,48,.10);border:1px solid rgba(124,86,48,.2)',
        'manager' => 'background:rgba(31,97,141,.10);border:1px solid rgba(31,97,141,.2)',
        'staff'   => 'background:rgba(46,125,82,.10);border:1px solid rgba(46,125,82,.2)',
        default   => 'background:var(--brand3);border:1px solid rgba(124,86,48,.2)',
    };
    $roleColor = match($user->role) {
        'admin'   => 'var(--brand)',
        'manager' => '#1F618D',
        'staff'   => 'var(--green)',
        default   => 'var(--brand)',
    };
    $roleDesc = match($user->role) {
        'admin'   => 'Akses penuh sistem',
        'manager' => 'Akses update & termin',
        'staff'   => 'Input data lapangan',
        default   => '',
    };
    @endphp

    <div style="margin:10px 14px 6px;padding:8px 10px;border-radius:var(--r-md);
                display:flex;align-items:center;gap:8px;{{ $roleStyle }}">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
             stroke="{{ $roleColor }}" stroke-width="2.5">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
        <div style="flex:1;min-width:0">
            <div style="font-size:11px;font-weight:700;color:{{ $roleColor }};
                        font-family:var(--ff-head)">
                {{ $user->rolePillLabel() }}
            </div>
            <div style="font-size:10px;color:var(--tx3);margin-top:1px">
                {{ $roleDesc }}
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav>
        <div class="sidebar-section">Utama</div>

        {{-- Dashboard — exact match: hanya 'dashboard' atau 'dashboard/...' --}}
        <a class="nav-item {{ $path === 'dashboard' ? 'active' : '' }}"
           id="nav-dashboard"
           href="{{ route('dashboard') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            <span class="nav-label">Dashboard</span>
        </a>

        {{-- Proyek — match 'projects' dan 'projects/...' tapi BUKAN 'projects/.../boq' agar BOQ punya active sendiri --}}
        <a class="nav-item {{ ($isActive('projects') && !$isActive('projects/create') || $path === 'projects') && !str_contains($path, '/boq') && !str_contains($path, '/versions') ? 'active' : '' }}"
           id="nav-proyek"
           href="{{ route('projects.index') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M3 7h18M3 12h18M3 17h10"/>
            </svg>
            <span class="nav-label">Proyek</span>
            @if(!empty($stats['running']) && $stats['running'] > 0)
            <span class="nav-badge">{{ $stats['running'] }}</span>
            @else
            <span class="nav-badge" id="navBadgeProyek" style="display:none">0</span>
            @endif
        </a>

        {{-- BOQ — aktif di halaman boq apapun --}}
        @php
        $boqActive = str_contains($path, '/boq') || str_contains($path, '/versions');
        $boqHref = isset($project)
            ? route('boq.index', $project)
            : route('projects.index');
        @endphp
        <a class="nav-item {{ $boqActive ? 'active' : '' }}"
           id="nav-boq"
           href="{{ $boqHref }}"
           onclick="if(!{{ isset($project) ? 'true' : 'false' }}){event.preventDefault();if(typeof showPage==='function')showPage('boq',this);}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                <path d="M14 2v6h6"/>
                <line x1="9" y1="13" x2="15" y2="13"/>
                <line x1="9" y1="17" x2="12" y2="17"/>
            </svg>
            <span class="nav-label">BOQ / RAB Detail</span>
        </a>

        {{-- Progress — route: /dashboard/progress --}}
        <a class="nav-item {{ $path === 'dashboard/progress' ? 'active' : '' }}" id="nav-progress"
           href="{{ route('dashboard.progress') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
            </svg>
            <span class="nav-label">Progress Fisik</span>
        </a>

        {{-- Termin — JS only (Fase 3) --}}
        <a class="nav-item" id="nav-termin" href="#"
           onclick="event.preventDefault();if(typeof showPage==='function')showPage('termin',this)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <rect x="1" y="4" width="22" height="16" rx="2"/>
                <line x1="1" y1="10" x2="23" y2="10"/>
            </svg>
            <span class="nav-label">Termin & Bayar</span>
        </a>

        <div class="sidebar-section">Analitik</div>

        {{-- Gantt — JS only (Fase 3) --}}
        <a class="nav-item" id="nav-gantt" href="#"
           onclick="event.preventDefault();if(typeof showPage==='function')showPage('gantt',this)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <line x1="4" y1="6" x2="12" y2="6"/>
                <line x1="4" y1="10" x2="18" y2="10"/>
                <line x1="8" y1="14" x2="20" y2="14"/>
                <line x1="10" y1="18" x2="18" y2="18"/>
            </svg>
            <span class="nav-label">Gantt Chart</span>
        </a>

        {{-- Budget — JS only (Fase 3) --}}
        <a class="nav-item" id="nav-budget" href="#"
           onclick="event.preventDefault();if(typeof showPage==='function')showPage('budget',this)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <line x1="12" y1="1" x2="12" y2="23"/>
                <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
            </svg>
            <span class="nav-label">Budget & Variance</span>
        </a>

        {{-- Approval --}}
        @php $pendingCount = isset($pending) ? $pending->count() : 0; @endphp
        <a class="nav-item {{ $isActive('approvals') ? 'active' : '' }}"
           id="nav-approval"
           href="{{ route('approvals.index') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M9 11l3 3L22 4"/>
                <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>
            </svg>
            <span class="nav-label">Approval</span>
            @if($pendingCount > 0)
            <span class="nav-badge" style="background:var(--amber);color:#fff">
                {{ $pendingCount }}
            </span>
            @endif
        </a>

        @if($user->isAdmin())
        <div class="sidebar-section">Admin</div>

        {{-- Audit Trail --}}
        <a class="nav-item admin-only {{ $isActive('audit') ? 'active' : '' }}"
           id="nav-audit"
           href="{{ route('audit.index') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M9 12h6M9 16h6M9 8h6M5 3h14a2 2 0 012 2v16a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
            </svg>
            <span class="nav-label">Audit Trail</span>
        </a>

        {{-- Export — JS only (Fase 3) --}}
        <a class="nav-item admin-only {{ $path === 'dashboard/export' ? 'active' : '' }}" id="nav-export"
           href="{{ route('dashboard.export') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            <span class="nav-label">Export & Laporan</span>
        </a>
        @endif

        {{-- Settings — JS only --}}
        <a class="nav-item" id="nav-settings" href="#"
           onclick="event.preventDefault();if(typeof showPage==='function')showPage('settings',this)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="12" r="3"/>
                <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83
                         0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4
                         0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83
                         -2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4
                         h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83
                         -2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09
                         a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83
                         l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09
                         a1.65 1.65 0 00-1.51 1z"/>
            </svg>
            <span class="nav-label">Pengaturan</span>
        </a>
    </nav>

    {{-- Sidebar CTA --}}
    @if($user->isAdmin())
    <a class="sidebar-cta admin-only"
       href="{{ route('projects.create') }}"
       style="text-decoration:none;display:flex;cursor:pointer">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 5v14M5 12h14"/>
        </svg>
        <div class="sidebar-cta-text">
            <div class="sidebar-cta-title">Buat Proyek Baru</div>
            <div class="sidebar-cta-sub">Tambah proyek & BOQ</div>
        </div>
    </a>
    @endif

    {{-- Sidebar Footer --}}
    <div class="sidebar-footer">
        <div class="session-info" id="sessionInfo">
            <div class="session-dot"></div>
            <span id="sessionStatusLabel">Sesi aktif</span>
        </div>

        <div class="user-card" title="Pengaturan"
             onclick="if(typeof showPage==='function')showPage('settings',document.getElementById('nav-settings'))">
            <div class="avatar" id="avatarEl">{{ $user->initials() }}</div>
            <div style="flex:1;min-width:0">
                <div class="user-name" id="userNameEl">{{ $user->name }}</div>
                <div class="user-role-text">
                    <span class="role-pill role-{{ $user->role }}" id="userRolePillEl">
                        {{ $user->rolePillLabel() }}
                    </span>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
            @csrf
            <button type="button" class="logout-btn" onclick="handleLogout()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Keluar
            </button>
        </form>
    </div>

</aside>
