/**
 * data-bridge.js — KonstruksiPro Fase 2C
 * =====================================================
 * Menggantikan data statis di SRC dengan data real
 * dari Laravel yang sudah di-inject via window.KP_DATA
 *
 * Strategy:
 * 1. window.KP_DATA di-inject oleh Blade dari controller
 * 2. Overwrite SRC.projects, ST.approvals dengan data real
 * 3. Trigger re-render semua komponen UI
 * 4. Semua fungsi JS lama (render.js, charts.js) tetap berjalan
 *
 * HARUS di-load SETELAH: data.js, render.js, charts.js, ui.js,
 *                        modal.js, auth.js, init.js, app-laravel.js
 */

const DataBridge = (function () {
    'use strict';

    // ── Format helpers ────────────────────────────────
    function toM(val) {
        // Konversi rupiah ke miliar (format data.js pakai miliar)
        return parseFloat((parseFloat(val) / 1e9).toFixed(2));
    }

    function mapStatus(status) {
        // Map Laravel status ke status yang dipakai JS lama
        const map = {
            'running'   : 'progress',
            'planning'  : 'planning',
            'completed' : 'done',
            'cancelled' : 'hold',
            'draft'     : 'planning',
        };
        return map[status] || 'planning';
    }

    function mapApprovalType(jenis) {
        const map = {
            'lock_baseline'   : 'amber',
            'restore_version' : 'blue',
            'update_rab'      : 'amber',
            'termin'          : 'green',
        };
        return map[jenis] || 'amber';
    }

    // ── Transform project dari Laravel ke format JS lama ──
    function transformProject(p) {
        return {
            id       : p.id,
            name     : p.nama_proyek,
            pm       : p.project_manager || '—',
            tipe     : p.tipe_pekerjaan  || '—',
            status   : mapStatus(p.status),
            prog     : p.progress || 0,
            kontrak  : toM(p.nilai_kontrak),
            real     : toM(p.total_realisasi || 0),
            lokasi   : p.lokasi || '—',
            client   : p.client || '—',
            durasi   : p.durasi_hari || 0,
            mulai    : p.tanggal_mulai_fmt || '—',
            selesai  : p.tanggal_selesai_fmt || '—',
            retensiPct: p.retensi_pct || 5,
            // Data ekstra untuk link ke Laravel
            _laravelId    : p.id,
            _kodeProyek   : p.kode_proyek,
            _statusRaw    : p.status,
        };
    }

    // ── Transform approval dari Laravel ke format JS lama ──
    function transformApproval(a, idx) {
        return {
            id        : a.id,
            type      : mapApprovalType(a.jenis),
            title     : a.judul + (a.project ? ' — ' + a.project : ''),
            meta      : (a.requester || '—') + ' · ' + (a.waiting || 'baru') + ' lalu · ' + (a.deskripsi || ''),
            priority  : a.waiting?.includes('jam') && parseInt(a.waiting) >= 2 ? 'high' : 'medium',
            dismissed : false,
            // Data ekstra
            _laravelId: a.id,
            _jenis    : a.jenis,
        };
    }

    // ── Override SRC & ST dengan data real ────────────
    function injectData() {
        const KP = window.KP_DATA;
        if (!KP) {
            console.warn('[DataBridge] window.KP_DATA tidak ditemukan, pakai data statis');
            return false;
        }

        // 1. Overwrite SRC.projects (unfreeze dulu via Object copy trick)
        if (KP.projects && Array.isArray(KP.projects)) {
            const mapped = KP.projects.map(transformProject);

            // SRC adalah frozen — kita replace referensi di ST dan sel
            // Karena SRC frozen, override via ST dan sel selectors
            window._KP_REAL_PROJECTS = mapped;
        }

        // 2. Overwrite ST.approvals
        if (KP.approvals && Array.isArray(KP.approvals)) {
            const mapped = KP.approvals.map(transformApproval);
            if (window.ST) {
                window.ST.approvals = mapped;
            }
            window._KP_REAL_APPROVALS = mapped;
        }

        // 3. Simpan stats
        if (KP.stats) {
            window._KP_STATS = KP.stats;
        }

        // 4. Simpan activity
        if (KP.activity) {
            window._KP_ACTIVITY = KP.activity;
        }

        return true;
    }

    // ── Override sel.projects() agar pakai data real ──
    function patchSelectors() {
        if (!window.sel || !window._KP_REAL_PROJECTS) return;

        const origProjects = window.sel.projects.bind(window.sel);

        // Override projects() untuk pakai data real
        window.sel.projects = function () {
            const data = window._KP_REAL_PROJECTS || [];
            const s    = window.ST?.filter?.status || 'all';
            const q    = (window.ST?.filter?.search || '').toLowerCase();

            return data.filter(p => {
                const ms = s === 'all' || p.status === s;
                const mq = !q ||
                    p.name.toLowerCase().includes(q) ||
                    p.pm.toLowerCase().includes(q) ||
                    p.client?.toLowerCase().includes(q) ||
                    p.lokasi?.toLowerCase().includes(q);
                return ms && mq;
            });
        };

        window.sel.tableProjects = function () {
            const tf = window.ST?.tableFilter || 'all';
            return window.sel.projects().filter(p =>
                tf === 'all' || p.status === tf
            );
        };

        window.sel.pendingApprovals = function () {
            const data = window._KP_REAL_APPROVALS || window.ST?.approvals || [];
            return data.filter(a => !a.dismissed);
        };
    }

    // ── Override openProjDrilldown → ke Laravel show page ──
    function patchProjDrilldown() {
        window.openProjDrilldown = function (id) {
            // Cari di data real dulu
            const proj = (window._KP_REAL_PROJECTS || []).find(p => p.id === id);
            if (proj && proj._laravelId) {
                // Navigasi ke halaman detail Laravel
                window.location.href = '/projects/' + proj._laravelId;
                return;
            }
            // Fallback ke data statis jika tidak ketemu
            if (typeof window._origOpenProjDrilldown === 'function') {
                window._origOpenProjDrilldown(id);
            }
        };
    }

    // ── Update KPI cards dengan data real ────────────
    function updateKpiCards() {
        const stats = window._KP_STATS;
        if (!stats) return;

        // Running count
        const runningEl = document.getElementById('kpiRunningCount');
        if (runningEl) runningEl.textContent = stats.running || 0;

        // Pending approvals
        const apprEls = [
            document.getElementById('kpiApprCount'),
            document.getElementById('kpiApprCountCard'),
        ];
        apprEls.forEach(el => {
            if (el) el.textContent = stats.pending_approvals || 0;
        });

        // Notif badge
        const badge = document.getElementById('notifBadge');
        if (badge) badge.textContent = stats.pending_approvals || 0;

        // Pending pill di approval sticky bar
        const pill = document.getElementById('pendingPill');
        if (pill) pill.textContent = (stats.pending_approvals || 0) + ' Pending';
    }

    // ── Update audit widget di dashboard ─────────────
    function updateAuditWidget() {
        const container = document.getElementById('auditWidgetBody');
        if (!container || !window._KP_ACTIVITY) return;

        const logs = window._KP_ACTIVITY;
        if (!logs.length) {
            container.innerHTML = `
                <div style="padding:16px;text-align:center;color:var(--tx4);font-size:12px">
                    Belum ada aktivitas
                </div>`;
            return;
        }

        container.innerHTML = logs.map(log => `
            <div style="display:flex;gap:10px;align-items:flex-start;
                padding:9px 14px;border-bottom:1px solid var(--border)">
                <div style="width:26px;height:26px;border-radius:50%;
                    background:var(--bg2);border:1px solid var(--border);
                    display:flex;align-items:center;justify-content:center;
                    flex-shrink:0;font-size:12px">${log.icon || '📝'}</div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:12.5px;color:var(--tx);line-height:1.4">
                        ${escHtml(log.deskripsi)}
                    </div>
                    <div style="font-size:10.5px;color:var(--tx4);margin-top:2px;
                        display:flex;gap:8px;flex-wrap:wrap">
                        <span>${escHtml(log.user || 'System')}</span>
                        ${log.project ? `<span>📁 ${escHtml(log.project)}</span>` : ''}
                        <span>${escHtml(log.time_ago)}</span>
                    </div>
                </div>
            </div>`
        ).join('');
    }

    // ── Re-render semua komponen UI ───────────────────
    function reRenderAll() {
        const fns = [
            'renderDashTable',
            'renderApprList',
            'renderAllProj',
            'renderBarChart',
            'renderDonut',
        ];
        fns.forEach(fn => {
            if (typeof window[fn] === 'function') {
                try {
                    if (fn === 'renderApprList') {
                        window[fn]('dashApprList');
                    } else {
                        window[fn]();
                    }
                } catch (e) {
                    console.warn('[DataBridge] ' + fn + ' error:', e);
                }
            }
        });

        updateKpiCards();
        updateAuditWidget();
    }

    function escHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // ── Main Init ─────────────────────────────────────
    function init() {
        const ok = injectData();
        if (!ok) return;

        patchSelectors();
        patchProjDrilldown();

        // Re-render setelah DOM ready dan JS lama sudah init
        // Delay sedikit agar init.js selesai dulu
        setTimeout(reRenderAll, 300);
    }

    return { init, reRenderAll, updateKpiCards, updateAuditWidget };
}());

// ── Auto init saat DOM siap ───────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    DataBridge.init();
});
