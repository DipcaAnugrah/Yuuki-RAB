/**
 * audit-widget.js — Dashboard Activity Widget
 * Mengambil recent activity dari Laravel API
 * dan merender ke dalam widget di halaman dashboard
 */

const AuditWidget = (function () {
    'use strict';

    const CSRF = () =>
        document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    // ── Fetch & Render ────────────────────────────────
    async function renderDashboardWidget(containerId = 'auditWidgetBody', limit = 8) {
        const container = document.getElementById(containerId);
        if (!container) return;

        container.innerHTML = buildSkeleton(limit);

        try {
            const res  = await fetch(`/audit/recent?limit=${limit}`, {
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF() },
            });
            if (!res.ok) throw new Error('Server error');
            const { data } = await res.json();

            if (!data || data.length === 0) {
                container.innerHTML = `
                    <div style="padding:24px;text-align:center;color:var(--tx4);font-size:12px">
                        Belum ada aktivitas tercatat
                    </div>`;
                return;
            }

            container.innerHTML = data.map(log => buildLogRow(log)).join('');
        } catch (err) {
            container.innerHTML = `
                <div style="padding:16px;font-size:12px;color:var(--red);text-align:center">
                    ⚠ Gagal memuat aktivitas
                </div>`;
        }
    }

    function buildLogRow(log) {
        return `
        <div style="display:flex;gap:10px;align-items:flex-start;
            padding:9px 14px;border-bottom:1px solid var(--border)">
            <div style="width:26px;height:26px;border-radius:50%;background:var(--bg2);
                border:1px solid var(--border);display:flex;align-items:center;
                justify-content:center;flex-shrink:0;font-size:12px">
                ${escHtml(log.icon)}
            </div>
            <div style="flex:1;min-width:0">
                <div style="font-size:12.5px;color:var(--tx);line-height:1.4">
                    ${escHtml(log.deskripsi)}
                </div>
                <div style="font-size:10.5px;color:var(--tx4);margin-top:2px;
                    display:flex;gap:8px;flex-wrap:wrap">
                    <span>${escHtml(log.user)}</span>
                    ${log.project ? `<span>📁 ${escHtml(log.project)}</span>` : ''}
                    <span>${escHtml(log.time_ago)}</span>
                </div>
            </div>
        </div>`;
    }

    function buildSkeleton(count) {
        return Array.from({ length: count }, (_, i) => `
            <div style="display:flex;gap:10px;padding:9px 14px;border-bottom:1px solid var(--border)">
                <div style="width:26px;height:26px;border-radius:50%;
                    background:var(--border);flex-shrink:0;
                    animation:kp-pulse 1.4s ease-in-out ${i * 0.1}s infinite alternate"></div>
                <div style="flex:1">
                    <div style="height:12px;background:var(--border);border-radius:4px;
                        width:${60 + Math.random() * 30}%;
                        animation:kp-pulse 1.4s ease-in-out ${i * 0.1}s infinite alternate"></div>
                    <div style="height:10px;background:var(--border);border-radius:4px;
                        width:40%;margin-top:5px;
                        animation:kp-pulse 1.4s ease-in-out ${i * 0.1 + 0.2}s infinite alternate"></div>
                </div>
            </div>`
        ).join('');
    }

    function escHtml(str) {
        return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;')
            .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    // ── CSS Inject (pulse animation) ──────────────────
    function injectStyles() {
        if (document.getElementById('audit-widget-styles')) return;
        const style = document.createElement('style');
        style.id = 'audit-widget-styles';
        style.textContent = `
            @keyframes kp-pulse {
                from { opacity: 1; }
                to   { opacity: .4; }
            }`;
        document.head.appendChild(style);
    }

    return { renderDashboardWidget };
}());

// ── Init ──────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    AuditWidget.renderDashboardWidget();
});
