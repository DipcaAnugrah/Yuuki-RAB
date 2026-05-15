/**
 * nav-router.js — Phase 2C Fixed v4
 *
 * PERUBAHAN UTAMA v4:
 * - JS-only pages (termin, gantt, budget, settings) sekarang SELALU ada di DOM
 *   karena di-include via layouts/app.blade.php → partials/js-only-pages.blade.php
 * - Tidak ada lagi redirect ke /dashboard?page=X → zero flash, zero reload
 * - showPage() langsung toggle div tanpa navigasi apapun
 * - Sidebar scroll position disimpan & di-restore setiap pindah halaman
 */

const NavRouter = (function () {
    'use strict';

    const ROUTE_MAP = {
        'dashboard' : '/dashboard',
        'proyek'    : '/projects',
        'progress'  : '/dashboard/progress',
        'audit'     : '/audit',
        'export'    : '/dashboard/export',
    };

    const JS_ONLY_PAGES = ['termin', 'gantt', 'budget', 'settings'];

    // ── Simpan posisi scroll sidebar ─────────────────
    function saveSidebarScroll() {
        try {
            var sidebar = document.querySelector('.sidebar');
            if (sidebar) sessionStorage.setItem('kp_sidebar_scroll', sidebar.scrollTop);
        } catch(e) {}
    }

    // ── Restore posisi scroll sidebar ────────────────
    function restoreSidebarScroll() {
        try {
            var saved = sessionStorage.getItem('kp_sidebar_scroll');
            if (!saved) return;
            var sidebar = document.querySelector('.sidebar');
            if (sidebar) sidebar.scrollTop = parseInt(saved, 10) || 0;
        } catch(e) {}
    }

    // ── Intercept showPage() ──────────────────────────
    var _origShowPage = window.showPage;

    window.showPage = function (id, navEl) {

        // ── 1. Halaman dengan Laravel route → redirect ──
        if (ROUTE_MAP[id]) {
            var target  = ROUTE_MAP[id];
            var current = window.location.pathname;
            if (current === target || current.startsWith(target + '/') ||
                (target === '/dashboard' && (current === '/' || current === '/dashboard'))) {
                if (typeof _origShowPage === 'function') _origShowPage(id, navEl);
                return;
            }
            saveSidebarScroll();
            window.location.href = target;
            return;
        }

        // ── 2. BOQ ──────────────────────────────────────
        if (id === 'boq') {
            saveSidebarScroll();
            if (window.KP_CURRENT_PROJECT && window.KP_CURRENT_PROJECT.id) {
                window.location.href = '/projects/' + window.KP_CURRENT_PROJECT.id + '/boq';
            } else {
                window.location.href = '/dashboard/boq';
            }
            return;
        }

        // ── 3. JS-only pages — toggle langsung, TANPA redirect ──
        // partials/js-only-pages.blade.php sudah di-include di semua halaman via layout
        if (JS_ONLY_PAGES.includes(id)) {
            var pageEl = document.getElementById('page-' + id);
            if (pageEl) {
                // Sembunyikan semua page
                document.querySelectorAll('.page').forEach(function (p) {
                    p.classList.remove('active');
                });
                // Reset semua nav-item
                document.querySelectorAll('.nav-item').forEach(function (n) {
                    n.classList.remove('active');
                });
                // Tampilkan target page
                pageEl.classList.add('active');
                // Aktifkan nav item
                var targetNav = navEl || document.getElementById('nav-' + id);
                if (targetNav) targetNav.classList.add('active');
                // Update topbar title
                var titles = {
                    termin: 'Termin & Pembayaran',
                    gantt: 'Gantt Chart',
                    budget: 'Budget & Variance',
                    settings: 'Pengaturan',
                };
                var titleEl = document.getElementById('topbarTitle');
                if (titleEl && titles[id]) titleEl.textContent = titles[id];
                // Simpan ke sessionStorage
                try { sessionStorage.setItem('kp_activePage', id); } catch(e) {}
            } else {
                // Fallback (seharusnya tidak terjadi)
                saveSidebarScroll();
                window.location.href = '/dashboard';
            }
            return;
        }

        // ── 4. Fallback ──────────────────────────────────
        if (typeof _origShowPage === 'function') {
            _origShowPage(id, navEl);
        }
    };

    // ── Patch tabel baris proyek ─────────────────────
    function patchProjectTableRows() {
        function patchRow(row) {
            if (row._kpPatched) return;
            row._kpPatched = true;
            var onclick = row.getAttribute('onclick') || '';
            var match   = onclick.match(/openProjDrilldown\((\d+)\)/);
            if (!match) return;
            var projId = parseInt(match[1]);
            row.removeAttribute('onclick');
            row.style.cursor = 'pointer';
            row.addEventListener('click', function (e) {
                if (e.target.closest('button, a, form, input')) return;
                saveSidebarScroll();
                window.location.href = '/projects/' + projId;
            });
        }

        var containers = [
            document.getElementById('dashTableBody'),
            document.getElementById('allProjBody'),
        ];

        containers.forEach(function (container) {
            if (!container) return;
            var obs = new MutationObserver(function (mutations) {
                mutations.forEach(function (m) {
                    m.addedNodes.forEach(function (node) {
                        if (node.nodeType !== 1) return;
                        if (node.tagName === 'TR') patchRow(node);
                        if (node.querySelectorAll) node.querySelectorAll('tr[onclick]').forEach(patchRow);
                    });
                });
            });
            obs.observe(container, { childList: true, subtree: true });
            container.querySelectorAll('tr[onclick]').forEach(patchRow);
        });
    }

    // ── Patch tombol dashboard ────────────────────────
    function patchDashboardButtons() {
        setTimeout(function () {
            document.querySelectorAll('[onclick*="showPage(\'proyek\'"]').forEach(function (el) {
                el.onclick = null;
                el.addEventListener('click', function (e) {
                    e.preventDefault();
                    saveSidebarScroll();
                    window.location.href = '/projects';
                });
            });
            var insightBtn = document.querySelector('.insight-cta-btn');
            if (insightBtn) {
                insightBtn.onclick = null;
                insightBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    saveSidebarScroll();
                    window.location.href = '/approvals';
                });
            }
        }, 500);
    }

    // ── Update breadcrumb title sesuai URL ────────────
    function updateBreadcrumb() {
        var titleEl = document.getElementById('topbarTitle');
        if (!titleEl) return;
        var path = window.location.pathname;
        var titleMap = [
            [/^\/dashboard\/progress/, 'Progress Fisik'],
            [/^\/dashboard\/boq/,      'BOQ / RAB'],
            [/^\/dashboard\/export/,   'Export & Laporan'],
            [/^\/dashboard\/audit/,    'Audit Trail'],
            [/^\/dashboard/,           'Dashboard'],
            [/^\/projects\/create/,    'Tambah Proyek'],
            [/^\/projects\/\d+\/versions\/compare/, 'Compare Versi'],
            [/^\/projects\/\d+\/versions/, 'Riwayat Revisi'],
            [/^\/projects\/\d+\/boq/,  'BOQ / RAB Detail'],
            [/^\/projects\/\d+\/edit/, 'Edit Proyek'],
            [/^\/projects\/\d+/,       'Detail Proyek'],
            [/^\/projects/,            'Manajemen Proyek'],
            [/^\/approvals/,           'Approval & Persetujuan'],
            [/^\/audit/,               'Audit Trail'],
        ];
        for (var i = 0; i < titleMap.length; i++) {
            if (titleMap[i][0].test(path)) {
                titleEl.textContent = titleMap[i][1];
                break;
            }
        }
    }

    // ── Init ──────────────────────────────────────────
    function init() {
        restoreSidebarScroll();
        patchProjectTableRows();
        patchDashboardButtons();
        updateBreadcrumb();
        window.addEventListener('beforeunload', saveSidebarScroll);
    }

    return { init };
}());

document.addEventListener('DOMContentLoaded', function () {
    NavRouter.init();
});