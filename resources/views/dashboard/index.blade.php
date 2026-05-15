{{-- dashboard/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{-- ════════ PAGE: DASHBOARD ════════ --}}
    <div class="page {{ ($activePage ?? 'dashboard') === 'dashboard' ? 'active' : '' }}" id="page-dashboard">

        {{-- Role-specific Welcome Banner (diisi oleh JS) --}}
        <div id="roleWelcomeBanner"></div>

        {{-- Alert Bar --}}
        <div class="alert-bar" id="alertBar">
            <div class="alert-row high" onclick="openKpiModal('overbudget')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <span class="alert-sev">Kritis</span>
                <span class="alert-text">2 proyek over budget · Jl. Hashmicro Office lebih Rp 0,5M dari RAB</span>
                <span class="alert-cta">Tinjau →</span>
                <button class="alert-x" onclick="dismissAlert(event,this)" aria-label="Tutup alert">✕</button>
            </div>
            <div class="alert-row med" onclick="showPage('termin',document.getElementById('nav-termin'))">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
                <span class="alert-sev">Perhatian</span>
                <span class="alert-text">Termin II Jl. Hashmicro siap diajukan · Progress fisik 88% sudah memenuhi
                    syarat</span>
                <span class="alert-cta">Proses →</span>
                <button class="alert-x" onclick="dismissAlert(event,this)" aria-label="Tutup alert">✕</button>
            </div>
        </div>

        {{-- Insight Panel --}}
        <div class="insight-panel">
            <div class="insight-main">
                <div class="insight-eyebrow">📊 Ringkasan Eksekutif · Q2 2025</div>
                <div class="insight-title">2 proyek berpotensi over budget, perlu tindakan segera</div>
                <div class="insight-rows">
                    <div class="insight-row">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                        <span>Interior Restaurant hampir selesai — <strong>92% fisik</strong>, sisa budget aman</span>
                    </div>
                    <div class="insight-row">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        <span>Gudang Logistik BSD — <strong>On Hold 2 minggu</strong>, keputusan resume dibutuhkan</span>
                    </div>
                    <div class="insight-row">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                        </svg>
                        <span>Termin II Jl. Hashmicro siap diajukan — <strong>nilai Rp 2,67M</strong></span>
                    </div>
                </div>
                <div class="insight-urgency">
                    <span class="urgency-blink"></span>
                    5 approval menunggu — terlama 4 jam. Tindak segera untuk menghindari hambatan operasional.
                </div>
                <button class="insight-cta-btn" onclick="openDrilldown('approval')">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="9 18 15 12 9 6" />
                    </svg>
                    Proses Approval Sekarang
                </button>
            </div>
            <div class="insight-divider"></div>
            <div class="insight-stats">
                <div class="insight-stat">
                    <div class="istat-val ok">62%</div>
                    <div class="istat-lbl">On Track</div>
                </div>
                <div class="insight-stat-div"></div>
                <div class="insight-stat">
                    <div class="istat-val danger">2</div>
                    <div class="istat-lbl">Over Budget</div>
                </div>
                <div class="insight-stat-div"></div>
                <div class="insight-stat">
                    <div class="istat-val warn">3</div>
                    <div class="istat-lbl">Risiko Delay</div>
                </div>
                <div class="insight-stat-div"></div>
                <div class="insight-stat">
                    <div class="istat-val" id="kpiApprCount" style="color:#94D2FF">5</div>
                    <div class="istat-lbl">Approval</div>
                </div>
            </div>
        </div>

        {{-- Approval Sticky (Manager & Staff) --}}
        <div class="approval-sticky manager-only staff-only" onclick="openDrilldown('approval')" id="apprStickyBar"
            style="display:none">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                <polyline points="14 2 14 8 20 8" />
            </svg>
            <div class="appr-sticky-text">
                <div class="appr-sticky-title">Approval Menunggu Tindakan Anda</div>
                <div class="appr-sticky-sub">Terlama sudah 4 jam — segera proses untuk kelancaran proyek</div>
            </div>
            <span class="appr-count-pill" id="pendingPill">5 Pending</span>
            <span class="appr-cta">Proses <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5">
                    <polyline points="9 18 15 12 9 6" />
                </svg></span>
        </div>

        {{-- KPI Grid --}}
        <div class="kpi-grid">
            <div class="kpi-card" style="--kpi-c:var(--red)" onclick="openKpiModal('overbudget')" tabindex="0">
                <div class="kpi-icon" style="background:var(--red-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </div>
                <div class="kpi-eyebrow">🔴 Over Budget</div>
                <div class="kpi-num danger">2</div>
                <div class="kpi-sub"><span class="dn">▲ 1</span> dari bulan lalu</div>
                <div class="kpi-action">Tinjau Sekarang <svg width="10" height="10" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5">
                        <polyline points="9 18 15 12 9 6" />
                    </svg></div>
            </div>
            <div class="kpi-card" style="--kpi-c:var(--amber)" onclick="openKpiModal('delay')" tabindex="0">
                <div class="kpi-icon" style="background:var(--amber-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--amber)" stroke-width="2">
                        <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                    </svg>
                </div>
                <div class="kpi-eyebrow">🟡 Risiko Delay</div>
                <div class="kpi-num warn">3</div>
                <div class="kpi-sub"><span class="dn">▲ 2</span> vs target waktu</div>
                <div class="kpi-action">Cek Jadwal <svg width="10" height="10" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5">
                        <polyline points="9 18 15 12 9 6" />
                    </svg></div>
            </div>
            <div class="kpi-card" style="--kpi-c:var(--green)" onclick="openKpiModal('ontrack')" tabindex="0">
                <div class="kpi-icon" style="background:var(--green-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                </div>
                <div class="kpi-eyebrow">🟢 On Track</div>
                <div class="kpi-num ok">62%</div>
                <div class="kpi-sub"><span class="up">▲ 4%</span> vs Q1 2025</div>
                <div class="kpi-action">Lihat Detail <svg width="10" height="10" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5">
                        <polyline points="9 18 15 12 9 6" />
                    </svg></div>
            </div>
            <div class="kpi-card" style="--kpi-c:var(--blue)" onclick="openDrilldown('approval')" tabindex="0">
                <div class="kpi-icon" style="background:var(--blue-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                    </svg>
                </div>
                <div class="kpi-eyebrow">🔵 Approval Pending</div>
                <div class="kpi-num info" id="kpiApprCountCard">5</div>
                <div class="kpi-sub">Terlama: <strong style="color:var(--tx)">4 jam</strong></div>
                <div class="kpi-action">Proses Sekarang <svg width="10" height="10" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5">
                        <polyline points="9 18 15 12 9 6" />
                    </svg></div>
            </div>
        </div>
        {{-- Audit Widget (di halaman dashboard) --}}
        <div class="table-card" style="margin-bottom:18px" id="auditWidgetCard">
            <div style="padding:12px 14px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between">
                <span class="table-title">Aktivitas Terbaru</span>
                <a href="/audit" class="tbl-link admin-only">Lihat Semua →</a>
            </div>
            <div id="auditWidgetBody"></div>
        </div>
        {{-- Charts Row --}}
        <div class="charts-row">
            <div class="chart-card">
                <div class="chart-hd">
                    <div>
                        <div class="chart-title">Nilai Kontrak vs Realisasi Biaya</div>
                        <div class="chart-sub">Per proyek aktif · dalam miliar rupiah</div>
                    </div>
                    <div style="display:flex;gap:4px">
                        <button class="tab active" onclick="toggleChartView('bar',this)">Bar</button>
                        <button class="tab" onclick="toggleChartView('tbl',this)">Tabel</button>
                    </div>
                </div>
                <div id="chartBar">
                    <div class="bar-chart" id="barChartEl"></div>
                    <div class="legend-row">
                        <div class="leg-item">
                            <div class="leg-dot" style="background:var(--brand);opacity:.55"></div>Nilai Kontrak
                        </div>
                        <div class="leg-item">
                            <div class="leg-dot" style="background:var(--blue)"></div>Realisasi
                        </div>
                        <div class="leg-item">
                            <div class="leg-dot" style="background:var(--red)"></div>Over Budget
                        </div>
                    </div>
                </div>
                <div id="chartTbl" style="display:none;overflow-x:auto">
                    <table>
                        <thead>
                            <tr>
                                <th>Proyek</th>
                                <th style="text-align:right">Kontrak (M)</th>
                                <th style="text-align:right">Realisasi (M)</th>
                                <th style="text-align:right">Deviasi</th>
                            </tr>
                        </thead>
                        <tbody id="chartTblBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="chart-card">
                <div class="chart-hd">
                    <div>
                        <div class="chart-title">Status Proyek</div>
                        <div class="chart-sub">Distribusi Q2 2025</div>
                    </div>
                </div>
                <div class="donut-wrap">
                    <div class="donut-svg-wrap">
                        <svg width="130" height="130" viewBox="0 0 100 100" style="transform:rotate(-90deg)"
                            id="donutSvg"></svg>
                        <div class="donut-center-label">
                            <div style="font-family:var(--ff-head);font-size:21px;font-weight:700;color:var(--tx)">8</div>
                            <div style="font-size:10px;color:var(--tx3)">Total</div>
                        </div>
                    </div>
                    <div class="donut-legend" id="donutLegend"></div>
                </div>
            </div>
        </div>

        {{-- Bottom Row --}}
        <div class="bottom-row">
            <div class="table-card">
                <div class="table-topbar">
                    <span class="table-title">Proyek Aktif</span>
                    <div class="filter-chips" id="tableChips">
                        <button class="chip active" onclick="filterTable('all',this)">Semua</button>
                        <button class="chip" onclick="filterTable('progress',this)">Berjalan</button>
                        <button class="chip" onclick="filterTable('planning',this)">Planning</button>
                        <button class="chip" onclick="filterTable('hold',this)">On Hold</button>
                    </div>
                    <span class="tbl-link admin-only"
                        onclick="showPage('proyek',document.getElementById('nav-proyek'))">Semua →</span>
                    <span class="tbl-link manager-only"
                        onclick="showPage('proyek',document.getElementById('nav-proyek'))">Semua →</span>
                </div>
                <div style="overflow-x:auto">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Proyek</th>
                                <th>Status</th>
                                <th>Fisik</th>
                                <th style="text-align:right">Deviasi Biaya</th>
                            </tr>
                        </thead>
                        <tbody id="dashTableBody"></tbody>
                    </table>
                </div>
                <div id="dashPager"
                    style="display:none;align-items:center;gap:6px;padding:10px 14px;border-top:1px solid var(--border)">
                </div>
                <div id="dashTableEmpty" style="display:none">
                    <div class="empty-state">
                        <div class="empty-icon">📋</div>
                        <div class="empty-title">Tidak ada proyek ditemukan</div>
                        <div class="empty-desc">Coba ubah filter atau kata kunci pencarian</div>
                        <div class="empty-btn" onclick="resetFilter()">Reset Filter</div>
                    </div>
                </div>
            </div>

            <div class="appr-panel">
                <div class="appr-panel-hd">
                    <span class="appr-panel-title">Approval Pending</span>
                    <span class="tbl-link" onclick="openDrilldown('approval')" id="apprCountLink">5 Pending →</span>
                </div>
                <div class="appr-items" id="dashApprList"></div>
                <div id="dashApprEmpty" style="display:none">
                    <div class="empty-state">
                        <div class="empty-icon">✅</div>
                        <div class="empty-title">Semua beres!</div>
                        <div class="empty-desc">Tidak ada approval yang menunggu</div>
                    </div>
                </div>
            </div>
        </div>
    </div>{{-- /page-dashboard --}}

    {{-- ════════ PAGE: PROYEK ════════ --}}
    <div class="page {{ ($activePage ?? 'dashboard') === 'proyek' ? 'active' : '' }}" id="page-proyek">
        <div style="display:flex;align-items:center;gap:10px;padding:10px 14px;background:rgba(31,97,141,.07);border:1px solid rgba(31,97,141,.2);border-radius:8px;margin-bottom:16px;font-size:12.5px;color:#1F618D"
            class="staff-only">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
            <span>Mode Staff — Anda hanya dapat melihat daftar proyek. Tambah/edit memerlukan akses Admin atau
                Manager.</span>
        </div>
        <div class="page-hd">
            <div class="page-hd-left">
                <div class="page-title">Manajemen Proyek</div>
                <div class="page-desc">Seluruh proyek aktif · Q2 2025</div>
            </div>
            <div class="page-hd-cta">
                <button class="btn-cta-secondary" onclick="openModal('filterProyek')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                    </svg>
                    Filter
                </button>
                <button class="btn-cta-primary admin-only" onclick="openModal('projBaru')" style="display:flex">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Tambah Proyek
                </button>
            </div>
        </div>
        <div class="table-card">
            <div style="overflow-x:auto">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Proyek</th>
                            <th>PM</th>
                            <th>Tipe</th>
                            <th>Status</th>
                            <th>Progress Fisik</th>
                            <th style="text-align:right">Nilai Kontrak</th>
                            <th style="text-align:right">Realisasi</th>
                            <th style="text-align:right">Deviasi</th>
                        </tr>
                    </thead>
                    <tbody id="allProjBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ════════ PAGE: BOQ ════════ --}}
    <div class="page {{ ($activePage ?? 'dashboard') === 'boq' ? 'active' : '' }}" id="page-boq">
        <div class="page-hd">
            <div class="page-hd-left">
                <div class="page-title">BOQ / RAB Detail</div>
                <div class="page-desc">Bill of Quantities per divisi pekerjaan · Pilih proyek di bawah</div>
            </div>
            <div class="page-hd-cta">
                <button class="btn-cta-secondary admin-only" onclick="openModal('exportExcel')" style="display:flex">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                    Export Excel
                </button>
                <button class="btn-cta-primary admin-only" onclick="openModal('tambahItem')" style="display:flex">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Tambah Item
                </button>
            </div>
        </div>
        <div class="boq-proj-grid" id="boqProjGrid"></div>
        <div class="boq-summary-strip" id="boqSummaryStrip" style="display:none">
            <div class="boq-sum-item">
                <div class="boq-sum-label">Total RAB</div>
                <div class="boq-sum-val" id="boqTotalRAB">—</div>
            </div>
            <div class="boq-sum-item">
                <div class="boq-sum-label">Realisasi</div>
                <div class="boq-sum-val" id="boqTotalReal">—</div>
            </div>
            <div class="boq-sum-item">
                <div class="boq-sum-label">Deviasi</div>
                <div class="boq-sum-val" id="boqDeviasi">—</div>
            </div>
            <div class="boq-sum-item">
                <div class="boq-sum-label">Serapan</div>
                <div class="boq-sum-val" id="boqSerapan">—</div>
            </div>
            <div style="margin-left:auto;display:flex;align-items:center;gap:8px"><span id="boqStatusBadge"></span></div>
        </div>
        <div class="table-card" id="boqTableCard">
            <div style="overflow-x:auto">
                <table id="boqTable" style="min-width:750px">
                    <thead>
                        <tr>
                            <th style="width:50px;text-align:center">No.</th>
                            <th>Uraian Pekerjaan</th>
                            <th style="text-align:right;width:70px">Vol.</th>
                            <th style="width:50px">Sat.</th>
                            <th style="text-align:right;width:130px">Harga Satuan</th>
                            <th style="text-align:right;width:130px">Sub Total</th>
                            <th style="text-align:right;width:130px">Realisasi</th>
                            <th style="text-align:right;width:100px">Deviasi</th>
                            <th style="width:60px;text-align:center" class="admin-only">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="boqBody">
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <div class="empty-icon">📋</div>
                                    <div class="empty-title">Pilih proyek untuk melihat BOQ</div>
                                    <div class="empty-desc">Klik salah satu kartu proyek di atas untuk menampilkan Bill of
                                        Quantities</div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ════════ PAGE: PROGRESS ════════ --}}
    <div class="page {{ ($activePage ?? 'dashboard') === 'progress' ? 'active' : '' }}" id="page-progress">
        <div class="page-hd">
            <div class="page-hd-left">
                <div class="page-title">Progress Fisik & Keuangan</div>
                <div class="page-desc">Perbandingan kemajuan fisik lapangan vs penyerapan anggaran</div>
            </div>
            <div class="page-hd-cta">
                <button class="btn-cta-primary manager-only" onclick="openModal('updateProgress')" style="display:flex">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                    </svg>
                    Update Progress
                </button>
                <button class="btn-cta-primary staff-only" onclick="openModal('updateProgress')" style="display:flex">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                    </svg>
                    Input Progress
                </button>
            </div>
        </div>
        <div class="pfk-grid" id="pfkGrid"></div>
        <div class="chart-card" style="margin-bottom:18px">
            <div class="chart-hd">
                <div>
                    <div class="chart-title">Kurva S — Progress Kumulatif</div>
                    <div class="chart-sub">Rencana vs Aktual · Q2 2025</div>
                </div>
            </div>
            <svg class="scurve-svg" viewBox="0 0 700 200" id="scurveSvg" style="overflow:visible"></svg>
            <div class="legend-row" style="margin-top:10px">
                <div class="leg-item">
                    <div class="leg-dot" style="background:rgba(124,86,48,.4)"></div>Rencana (--)
                </div>
                <div class="leg-item">
                    <div class="leg-dot" style="background:var(--brand)"></div>Aktual
                </div>
            </div>
        </div>
    </div>

@endsection