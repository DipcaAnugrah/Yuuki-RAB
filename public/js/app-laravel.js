/**
 * app-laravel.js — Phase 2C
 * Bridge: menghubungkan UI JS lama dengan data real Laravel
 * Data di-inject dari Blade via window.KP_USER dan window.KP_DATA
 */

// ── doLogout: GLOBAL scope ────────────────────────────
window.doLogout = function () {
    var form = document.getElementById('logoutForm');
    if (form) { form.submit(); return; }
    var f    = document.createElement('form');
    f.method = 'POST';
    f.action = window.KP_LOGOUT_URL || '/logout';
    var csrf   = document.createElement('input');
    csrf.type  = 'hidden';
    csrf.name  = '_token';
    var meta   = document.querySelector('meta[name="csrf-token"]');
    csrf.value = window.KP_CSRF || (meta ? meta.content : '');
    f.appendChild(csrf);
    document.body.appendChild(f);
    f.submit();
};

window.handleLogout = function () {
    if (typeof showConfirm === 'function') {
        showConfirm(
            'Konfirmasi Keluar',
            'Anda akan keluar dari sistem. Semua sesi aktif akan diakhiri.<br>' +
            '<span style="font-size:12px;color:var(--tx3)">Pastikan semua data sudah tersimpan.</span>',
            'Keluar', 'var(--red)',
            function () {
                if (typeof showLoading === 'function') showLoading('Mengakhiri sesi...');
                setTimeout(window.doLogout, 600);
            }
        );
    } else {
        if (confirm('Yakin ingin keluar?')) window.doLogout();
    }
};

(function () {
    'use strict';

    // ── 1. Sync KP_USER ke sessionStorage ────────────
    if (window.KP_USER) {
        try {
            sessionStorage.setItem('kp_user', JSON.stringify({
                name    : window.KP_USER.name,
                email   : window.KP_USER.email,
                role    : window.KP_USER.role,
                loginAt : window.KP_USER.loginAt,
            }));
        } catch (e) { console.warn('[KP] sessionStorage error:', e); }
    }

    document.addEventListener('DOMContentLoaded', function () {

        // ── 2. Active page — sidebar active state sudah di-set oleh PHP (Blade) ──
        // JANGAN manipulasi classList nav-item di sini. Setiap controller/sidebar
        // sudah menentukan nav mana yang active via $isActive / $path check di PHP.
        // Manipulasi JS di sini menyebabkan nav-dashboard aktif di semua halaman.
        var activePage = window.KP_ACTIVE_PAGE || 'dashboard';

        // ── 3. Session label ──────────────────────────
        var sessionLbl = document.getElementById('sessionStatusLabel');
        if (sessionLbl && window.KP_USER) {
            var mins = Math.round((Date.now() - window.KP_USER.loginAt) / 60000);
            sessionLbl.textContent = mins < 1
                ? 'Baru saja masuk'
                : 'Masuk ' + mins + ' menit lalu';
        }

        // ── 4. Topbar role badge ──────────────────────
        var badge = document.getElementById('topbarRoleBadge');
        if (badge && window.KP_USER) {
            var styles = {
                admin   : 'background:rgba(124,86,48,.12);color:var(--brand);border:1px solid rgba(124,86,48,.2)',
                manager : 'background:rgba(31,97,141,.12);color:#1F618D;border:1px solid rgba(31,97,141,.2)',
                staff   : 'background:rgba(46,125,82,.12);color:var(--green);border:1px solid rgba(46,125,82,.2)',
            };
            badge.style.cssText = styles[window.KP_USER.role] || styles.admin;
            badge.textContent   = window.KP_USER.rolePillLabel;
        }

        // ── 5. Welcome banner ─────────────────────────
        if (typeof renderRoleWelcomeBanner === 'function') {
            renderRoleWelcomeBanner();
        }

        // ── 6. Sync ST.currentRole ────────────────────
        if (window.ST && window.KP_USER) {
            window.ST.currentRole = window.KP_USER.role;
        }

        // ── 7. Notif badge dari KP_DATA ───────────────
        if (window.KP_DATA && window.KP_DATA.stats) {
            var pendingCount = window.KP_DATA.stats.pending_approvals || 0;
            var notifBadge   = document.getElementById('notifBadge');
            if (notifBadge) {
                notifBadge.textContent  = pendingCount;
                notifBadge.style.display= pendingCount > 0 ? '' : 'none';
            }
            // Approval count link
            var apprLink = document.getElementById('apprCountLink');
            if (apprLink) apprLink.textContent = pendingCount + ' Pending →';
        }

        // ── 8. Update topbar dengan info proyek (jika ada) ──
        if (window.KP_CURRENT_PROJECT) {
            var breadcrumb = document.getElementById('topbarBreadcrumb');
            if (breadcrumb) {
                // Breadcrumb sudah dihandle oleh nav-router.js
            }
        }
    });

}());
