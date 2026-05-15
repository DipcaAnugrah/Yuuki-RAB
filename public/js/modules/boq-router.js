/**
 * boq-router.js — KonstruksiPro Fase 2C
 * =====================================================
 * Patch halaman BOQ di dashboard:
 * - Project cards → link ke /projects/{id}/boq
 * - BOQ table render dari data real (jika tersedia)
 * - Summary strip dari data real
 */

const BOQRouter = (function () {
    'use strict';

    // ── Patch BOQ project grid ────────────────────────
    // Grid ini dirender oleh initBOQProjGrid() di render.js
    // Kita observer perubahan dan patch setiap card yang muncul

    function patchBOQProjGrid() {
        const grid = document.getElementById('boqProjGrid');
        if (!grid) return;

        // Observer: setiap kali grid dirender ulang, patch semua card
        const observer = new MutationObserver(function () {
            patchAllBOQCards();
        });
        observer.observe(grid, { childList: true, subtree: false });

        // Patch yang sudah ada
        patchAllBOQCards();
    }

    function patchAllBOQCards() {
        const grid = document.getElementById('boqProjGrid');
        if (!grid) return;

        grid.querySelectorAll('.boq-proj-card').forEach(function (card) {
            if (card._patched) return;
            card._patched = true;

            // Ambil project id dari id attribute: "boqCard-5"
            const idMatch = card.id?.match(/boqCard-(\d+)/);
            if (!idMatch) return;

            const projId = parseInt(idMatch[1]);
            const origOnclick = card.onclick;

            card.onclick = null;
            card.style.cursor = 'pointer';
            card.addEventListener('click', function (e) {
                e.preventDefault();
                window.location.href = '/projects/' + projId + '/boq';
            });
        });
    }

    // ── Override selectBOQProj → ke Laravel BOQ page ─
    if (typeof window.selectBOQProj !== 'undefined') {
        const _orig = window.selectBOQProj;
        window.selectBOQProj = function (id) {
            window.location.href = '/projects/' + id + '/boq';
        };
    } else {
        // Define kalau belum ada
        window.selectBOQProj = function (id) {
            window.location.href = '/projects/' + id + '/boq';
        };
    }

    // ── Patch BOQ export button ───────────────────────
    function patchBOQExport() {
        const exportBtn = document.querySelector('[onclick*="exportExcel"], [onclick*="tambahItem"]');
        if (!exportBtn) return;
        // Export masih JS untuk sekarang — akan diimplementasi Fase 3
    }

    // ── Init ──────────────────────────────────────────
    function init() {
        patchBOQProjGrid();
        patchBOQExport();

        // Re-patch setiap kali halaman BOQ diaktifkan
        const origShowPage = window.showPage;
        // MutationObserver sudah handle re-patch
    }

    return { init, patchAllBOQCards };
}());

document.addEventListener('DOMContentLoaded', function () {
    BOQRouter.init();
});
