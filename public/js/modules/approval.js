/**
 * approval.js — Modul Approval Panel
 * Menggantikan render approval statis dari data.js
 * dengan data real dari Laravel API
 *
 * Dipanggil dari: openDrilldown('approval') di ui.js
 */

const ApprovalPanel = (function () {
    'use strict';

    const CSRF = () =>
        document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    // ── API Helpers ───────────────────────────────────
    async function fetchPending() {
        const res = await fetch('/approvals/pending', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF() },
        });
        if (!res.ok) throw new Error('Gagal memuat data approval');
        return res.json();
    }

    async function postAction(url, data) {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept':        'application/json',
                'X-CSRF-TOKEN':  CSRF(),
            },
            body: JSON.stringify(data),
        });
        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Server error');
        return json;
    }

    // ── Render Panel ──────────────────────────────────
    async function render(containerId = 'dd-approval-body') {
        const container = document.getElementById(containerId);
        if (!container) return;

        container.innerHTML = `
            <div style="padding:24px;text-align:center;color:var(--tx4)">
                <div style="font-size:12px">Memuat data approval...</div>
            </div>`;

        try {
            const { data, total } = await fetchPending();

            // Update badge count di topbar
            const badge = document.getElementById('notifBadge');
            if (badge) badge.textContent = total;

            // Update KPI cards di dashboard
            const kpiEl1 = document.getElementById('kpiApprCount');
            const kpiEl2 = document.getElementById('kpiApprCountCard');
            const pill   = document.getElementById('pendingPill');
            const link   = document.getElementById('apprCountLink');
            if (kpiEl1)  kpiEl1.textContent  = total;
            if (kpiEl2)  kpiEl2.textContent  = total;
            if (pill)    pill.textContent     = `${total} Pending`;
            if (link)    link.textContent     = `${total} Pending →`;

            if (total === 0) {
                container.innerHTML = `
                    <div style="padding:48px 24px;text-align:center">
                        <div style="font-size:28px;margin-bottom:8px">✅</div>
                        <div style="font-size:14px;font-weight:600;color:var(--tx)">Semua beres!</div>
                        <div style="font-size:12px;color:var(--tx3);margin-top:4px">
                            Tidak ada approval yang menunggu tindakan
                        </div>
                    </div>`;
                return;
            }

            container.innerHTML = data.map(item => buildApprovalCard(item)).join('');
        } catch (err) {
            container.innerHTML = `
                <div style="padding:24px;text-align:center;color:var(--red);font-size:12px">
                    ⚠ ${err.message}
                    <br><button class="btn btn-ghost" style="margin-top:8px;font-size:11px"
                        onclick="ApprovalPanel.render()">Coba Lagi</button>
                </div>`;
        }
    }

    function buildApprovalCard(item) {
        const canReview = window.KP_USER?.role === 'admin' ||
                          window.KP_USER?.role === 'manager';

        return `
        <div class="appr-item" id="appr-${item.id}"
             style="padding:14px 16px;border-bottom:1px solid var(--border)">
            <div style="display:flex;align-items:flex-start;gap:10px">
                <div style="flex:1;min-width:0">
                    <div style="font-size:13px;font-weight:600;color:var(--tx)">
                        ${escHtml(item.judul)}
                    </div>
                    <div style="font-size:11.5px;color:var(--tx3);margin-top:2px">
                        ${escHtml(item.project ?? '')}
                        ${item.version ? `· <span style="font-family:var(--ff-mono)">${escHtml(item.version)}</span>` : ''}
                    </div>
                    ${item.deskripsi ? `
                    <div style="font-size:11px;color:var(--tx4);margin-top:4px">
                        ${escHtml(item.deskripsi)}
                    </div>` : ''}
                    <div style="display:flex;gap:10px;margin-top:6px;font-size:10.5px;color:var(--tx4)">
                        <span>👤 ${escHtml(item.requester)}</span>
                        <span>⏱ ${escHtml(item.waiting)} lalu</span>
                        <span style="font-family:var(--ff-mono);background:var(--bg2);
                            padding:1px 5px;border-radius:3px">${escHtml(item.jenis)}</span>
                    </div>
                </div>
                <span class="status-pill ${item.status_class}" style="flex-shrink:0">
                    ${escHtml(item.status_label)}
                </span>
            </div>

            ${canReview ? `
            <div class="appr-btns" style="display:flex;gap:8px;margin-top:10px">
                <button class="appr-btn approve"
                    onclick="ApprovalPanel.approve(${item.id}, '${escAttr(item.judul)}')">
                    ✅ Setujui
                </button>
                <button class="appr-btn reject"
                    onclick="ApprovalPanel.openRejectModal(${item.id}, '${escAttr(item.judul)}')">
                    ❌ Tolak
                </button>
            </div>` : ''}
        </div>`;
    }

    // ── Actions ───────────────────────────────────────
    async function approve(id, judul) {
        if (!confirm(`Setujui "${judul}"?`)) return;
        try {
            const res = await postAction(`/approvals/${id}/approve`, { catatan: '' });
            if (typeof toast === 'function') toast(res.message, 'green');
            // Hapus card dari panel
            document.getElementById(`appr-${id}`)?.remove();
            // Re-render jika panel kosong
            const body = document.getElementById('dd-approval-body');
            if (body && !body.querySelector('.appr-item')) {
                setTimeout(() => render(), 400);
            }
        } catch (e) {
            if (typeof toast === 'function') toast(e.message, 'red');
        }
    }

    function openRejectModal(id, judul) {
        // Buat inline modal reject di panel
        const existing = document.getElementById('inline-reject-modal');
        if (existing) existing.remove();

        const modal = document.createElement('div');
        modal.id = 'inline-reject-modal';
        modal.style.cssText = `
            position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;
            display:flex;align-items:center;justify-content:center;padding:20px`;
        modal.innerHTML = `
            <div style="background:var(--bg2);border:1px solid var(--border2);border-radius:12px;
                padding:20px;width:100%;max-width:400px">
                <div style="font-size:15px;font-weight:700;margin-bottom:12px">Tolak Approval</div>
                <div style="font-size:12.5px;color:var(--tx3);margin-bottom:12px">
                    "${escHtml(judul)}"
                </div>
                <textarea id="rejectNotes" style="width:100%;padding:8px 10px;border-radius:6px;
                    border:1px solid var(--border2);background:var(--bg);color:var(--tx);
                    font-family:var(--ff-body);font-size:13px;resize:vertical;min-height:80px"
                    placeholder="Alasan penolakan (wajib)..."></textarea>
                <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:12px">
                    <button class="btn btn-ghost" onclick="document.getElementById('inline-reject-modal').remove()">
                        Batal
                    </button>
                    <button class="btn btn-primary" style="background:var(--red);border-color:var(--red)"
                        onclick="ApprovalPanel.submitReject(${id})">
                        ❌ Tolak
                    </button>
                </div>
            </div>`;
        document.body.appendChild(modal);
        document.getElementById('rejectNotes')?.focus();
    }

    async function submitReject(id) {
        const catatan = document.getElementById('rejectNotes')?.value.trim();
        if (!catatan) {
            if (typeof toast === 'function') toast('Alasan penolakan wajib diisi', 'red');
            return;
        }
        try {
            const res = await postAction(`/approvals/${id}/reject`, { catatan });
            document.getElementById('inline-reject-modal')?.remove();
            if (typeof toast === 'function') toast(res.message, 'green');
            document.getElementById(`appr-${id}`)?.remove();
            const body = document.getElementById('dd-approval-body');
            if (body && !body.querySelector('.appr-item')) {
                setTimeout(() => render(), 400);
            }
        } catch (e) {
            if (typeof toast === 'function') toast(e.message, 'red');
        }
    }

    // ── Helpers ───────────────────────────────────────
    function escHtml(str) {
        return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;')
            .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
    function escAttr(str) {
        return String(str ?? '').replace(/'/g,"\\'").replace(/"/g,"&quot;");
    }

    // ── Auto-refresh badge setiap 60 detik ───────────
    function startPolling(intervalMs = 60000) {
        setInterval(async () => {
            try {
                const res  = await fetch('/approvals/stats', {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF() },
                });
                const data = await res.json();
                const badge = document.getElementById('notifBadge');
                if (badge && data.pending !== undefined) {
                    badge.textContent = data.pending;
                    badge.style.display = data.pending > 0 ? '' : 'none';
                }
            } catch (e) { /* silent fail */ }
        }, intervalMs);
    }

    return { render, approve, openRejectModal, submitReject, startPolling };
}());

// ── Override openDrilldown agar pakai data real ───────
// Simpan fungsi lama jika ada
const _origOpenDrilldown = window.openDrilldown;
window.openDrilldown = function (type, ...args) {
    if (type === 'approval') {
        // Buka panel
        const panel   = document.getElementById('dd-approval');
        const overlay = document.querySelector('.drilldown-overlay, .sidebar-overlay');
        if (panel) {
            panel.classList.add('open');
            ApprovalPanel.render('dd-approval-body');
        } else if (typeof _origOpenDrilldown === 'function') {
            _origOpenDrilldown(type, ...args);
        }
        return;
    }
    if (typeof _origOpenDrilldown === 'function') {
        _origOpenDrilldown(type, ...args);
    }
};

// ── Init saat DOM siap ────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    // Mulai polling badge setiap 60 detik
    ApprovalPanel.startPolling(60000);
});
