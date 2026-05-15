/* KonstruksiPro v6 — Dark Mode · Session Auth · Role Welcome Banner */
/* Depends on: data.js */

    // ═══════════════════════════════════════════════
    //  DARK MODE / THEME MANAGEMENT
    // ═══════════════════════════════════════════════
    function setTheme(mode) {
      localStorage.setItem('kp_theme', mode);
      applyTheme(mode);
      updateThemeUI(mode);
      const labels = { light: 'Mode Terang aktif', auto: 'Mode Otomatis (ikuti OS)', dark: 'Mode Gelap aktif' };
      toast(labels[mode] || mode, 'blue');
    }

    function applyTheme(mode) {
      const root = document.documentElement;
      root.removeAttribute('data-theme');
      if (mode === 'dark') {
        root.setAttribute('data-theme', 'dark');
      } else if (mode === 'light') {
        root.setAttribute('data-theme', 'light');
      }
      // 'auto' relies on @media prefers-color-scheme — no attr needed
    }

    function updateThemeUI(mode) {
      ['light', 'auto', 'dark'].forEach(m => {
        const btn = document.getElementById('theme' + m.charAt(0).toUpperCase() + m.slice(1));
        if (btn) {
          btn.classList.toggle('active', m === mode);
          btn.setAttribute('aria-pressed', m === mode ? 'true' : 'false');
        }
      });
      const lbl = document.getElementById('themeCurrentLabel');
      if (lbl) {
        const labels = {
          light: 'Terang (Light mode)',
          auto: 'Otomatis (mengikuti pengaturan OS)',
          dark: 'Gelap (Dark mode)'
        };
        lbl.textContent = labels[mode] || mode;
      }
    }



    // ═══════════════════════════════════════════════
    //  SESSION MANAGEMENT & AUTH
    // ═══════════════════════════════════════════════

    // Load session data and update UI

    // ════════════════════════════════════════════════════════
    //  ROLE-SPECIFIC WELCOME BANNER
    // ════════════════════════════════════════════════════════
    function renderRoleWelcomeBanner() {
      const banner = document.getElementById('roleWelcomeBanner');
      if (!banner) return;
      try {
        const u = JSON.parse(sessionStorage.getItem('kp_user') || '{}');
        const role = u.role || ST.currentRole || 'admin';

        const cfg = {
          admin: {
            bg: 'linear-gradient(135deg,#3D1F0A 0%,#7C5630 100%)',
            border: 'rgba(124,86,48,.3)',
            color: '#fff',
            icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>`,
            title: `Selamat datang, ${u.name || 'Admin'}`,
            sub: 'Mode Admin — Anda memiliki akses penuh ke seluruh sistem: proyek, BOQ, audit trail, dan laporan.',
            pill: { text: 'Akses Penuh', bg: 'rgba(255,255,255,.15)', color: '#fff' },
            shortcuts: [
              { label: '+ Proyek Baru', page: 'proyek', icon: '📋' },
              { label: 'Audit Trail', page: 'audit', icon: '🔍' },
              { label: 'Export Data', page: 'export', icon: '📤' },
            ]
          },
          manager: {
            bg: 'linear-gradient(135deg,#0A2540 0%,#1F618D 100%)',
            border: 'rgba(31,97,141,.3)',
            color: '#fff',
            icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>`,
            title: `Selamat datang, ${u.name || 'Manager'}`,
            sub: 'Mode Manager — Kelola progress proyek, ajukan termin, dan approve permintaan tim lapangan.',
            pill: { text: 'Akses Terbatas', bg: 'rgba(255,255,255,.15)', color: '#fff' },
            shortcuts: [
              { label: 'Update Progress', page: 'progress', icon: '📈' },
              { label: 'Termin & Bayar', page: 'termin', icon: '💰' },
              { label: 'Gantt Chart', page: 'gantt', icon: '📅' },
            ]
          },
          staff: {
            bg: 'linear-gradient(135deg,#0A2E1A 0%,#2E7D52 100%)',
            border: 'rgba(46,125,82,.3)',
            color: '#fff',
            icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>`,
            title: `Selamat datang, ${u.name || 'Staff'}`,
            sub: 'Mode Staff — Input data lapangan, lihat BOQ proyek Anda, dan kirim permintaan perubahan.',
            pill: { text: 'Input Only', bg: 'rgba(255,255,255,.15)', color: '#fff' },
            shortcuts: [
              { label: 'Lihat BOQ', page: 'boq', icon: '📊', action: null },
              { label: 'Input Progress', page: null, icon: '✏️', action: "openModal('updateProgress')" },
              { label: 'Pengaturan', page: 'settings', icon: '⚙️', action: null },
            ]
          }
        };

        const c = cfg[role] || cfg.admin;
        const shortcutHtml = c.shortcuts.map(s => {
          const onclickVal = s.action
            ? s.action
            : `showPage('${s.page}',document.getElementById('nav-${s.page}'))`;
          return `<button onclick="${onclickVal}"
            style="padding:5px 11px;border-radius:6px;border:1px solid rgba(255,255,255,.25);background:rgba(255,255,255,.1);color:#fff;font-size:11px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:5px;transition:background .15s;white-space:nowrap"
            onmouseover="this.style.background='rgba(255,255,255,.2)'"
            onmouseout="this.style.background='rgba(255,255,255,.1)'"
          >${s.icon} ${s.label}</button>`;
        }).join('');

        banner.style.cssText = `margin-bottom:16px;padding:16px 20px;border-radius:12px;display:flex;align-items:flex-start;gap:14px;animation:fadeSlide .4s ease both;background:${c.bg};border:1px solid ${c.border};box-shadow:0 4px 20px rgba(0,0,0,.15)`;
        banner.innerHTML = `
          <div style="flex-shrink:0;width:40px;height:40px;border-radius:10px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center">${c.icon}</div>
          <div style="flex:1;min-width:0">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px">
              <span style="font-family:var(--ff-head);font-size:14px;font-weight:700;color:${c.color}">${c.title}</span>
              <span style="padding:2px 8px;border-radius:4px;font-size:10px;font-weight:700;background:${c.pill.bg};color:${c.pill.color};border:1px solid rgba(255,255,255,.2)">${c.pill.text}</span>
            </div>
            <div style="font-size:12px;color:rgba(255,255,255,.78);margin-bottom:10px;line-height:1.5">${c.sub}</div>
            <div style="display:flex;gap:6px;flex-wrap:wrap">${shortcutHtml}</div>
          </div>`;
      } catch(e) { banner.style.display = 'none'; }
    }

    // ── ROLE LANDING PAGES (sesuai dengan login.html) ──────────────
    const ROLE_LANDING = {
      admin:   { page: 'dashboard', label: 'Admin Dashboard',    desc: 'Akses penuh sistem' },
      manager: { page: 'progress',  label: 'Progress Proyek',    desc: 'Akses update & termin' },
      staff:   { page: 'boq',       label: 'BOQ & RAB',          desc: 'Input data lapangan' },
    };

    // ── ROLE INDICATOR COLORS ────────────────────────────────────
    const ROLE_INDICATOR_STYLE = {
      admin:   { bg: 'rgba(124,86,48,.10)',  border: 'rgba(124,86,48,.2)',  color: 'var(--brand)' },
      manager: { bg: 'rgba(31,97,141,.10)',  border: 'rgba(31,97,141,.2)',  color: '#1F618D' },
      staff:   { bg: 'rgba(46,125,82,.10)',  border: 'rgba(46,125,82,.2)',  color: 'var(--green)' },
    };

    function loadSession() {
      try {
        const raw = sessionStorage.getItem('kp_user');
        if (!raw) {
          window.location.href = 'login.html';
          return;
        }
        const user = JSON.parse(raw);
        const cfg  = ROLE_CONFIG[user.role] || ROLE_CONFIG.admin;
        const land = ROLE_LANDING[user.role] || ROLE_LANDING.admin;
        const ind  = ROLE_INDICATOR_STYLE[user.role] || ROLE_INDICATOR_STYLE.admin;

        // ── Avatar & nama ──
        const initials = user.name.split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase();
        document.getElementById('avatarEl').textContent = initials;
        document.getElementById('userNameEl').textContent = user.name;

        // ── Role pill (sidebar footer) ──
        const pill = document.getElementById('userRolePillEl');
        if (pill) { pill.className = 'role-pill ' + cfg.pill; pill.textContent = cfg.pillLabel; }

        // ── Set body role class (ini yang mengontrol visibility .admin-only dll) ──
        document.body.className = 'role-' + user.role;

        // ── Update active role indicator di sidebar ──
        const indicator = document.getElementById('activeRoleIndicator');
        if (indicator) {
          indicator.style.background = ind.bg;
          indicator.style.borderColor = ind.border;
          indicator.querySelector('svg').setAttribute('stroke', ind.color);
        }
        const roleLabel = document.getElementById('activeRoleLabel');
        if (roleLabel) { roleLabel.style.color = ind.color; roleLabel.textContent = cfg.pillLabel; }
        const roleDesc = document.getElementById('activeRoleDesc');
        if (roleDesc) roleDesc.textContent = land.desc;

        // ── Session label ──
        const sessionLbl = document.getElementById('sessionStatusLabel');
        if (sessionLbl) {
          const mins = Math.round((Date.now() - user.loginAt) / 60000);
          sessionLbl.textContent = mins < 1 ? 'Baru saja masuk' : `Masuk ${mins} menit lalu`;
        }

        // ── Settings pill ──
        const sp = document.getElementById('settRolePill');
        if (sp) {
          sp.className = 'role-pill ' + cfg.pill;
          sp.textContent = cfg.pillLabel + (user.role === 'admin' ? ' — Akses Penuh' : user.role === 'manager' ? ' — Akses Terbatas' : ' — Input Only');
        }

        // ── Sync global state ──
        ST.currentRole = user.role;

        // ── Render welcome banner sesuai role ──
        renderRoleWelcomeBanner();

        // ── Update topbar role badge ──
        const topbarBadge = document.getElementById('topbarRoleBadge');
        if (topbarBadge) {
          const badgeStyle = {
            admin:   'background:rgba(124,86,48,.12);color:var(--brand);border:1px solid rgba(124,86,48,.2)',
            manager: 'background:rgba(31,97,141,.12);color:#1F618D;border:1px solid rgba(31,97,141,.2)',
            staff:   'background:rgba(46,125,82,.12);color:var(--green);border:1px solid rgba(46,125,82,.2)',
          };
          topbarBadge.style.cssText = badgeStyle[user.role] || badgeStyle.admin;
          topbarBadge.textContent = cfg.pillLabel;
        }

        // ── Redirect ke landing page sesuai role jika belum ada saved page ──
        const savedPage = sessionStorage.getItem('kp_activePage');
        if (!savedPage || savedPage === 'dashboard') {
          // Hanya redirect ke non-dashboard jika role bukan admin
          if (user.role !== 'admin' && land.page !== 'dashboard') {
            sessionStorage.setItem('kp_activePage', land.page);
          }
        }

      } catch (e) {
        console.error('Session error:', e);
        window.location.href = 'login.html';
      }
    }

    function handleLogout() {
      showConfirm(
        'Konfirmasi Keluar',
        'Anda akan keluar dari sistem. Semua sesi aktif akan diakhiri.<br><span style="font-size:12px;color:var(--tx3)">Pastikan semua data sudah tersimpan sebelum keluar.</span>',
        'Keluar',
        'var(--red)',
        () => {
          showLoading('Mengakhiri sesi...');
          setTimeout(() => {
            sessionStorage.removeItem('kp_user');
            sessionStorage.removeItem('kp_activePage');
            window.location.href = 'login.html';
          }, 700);
        }
      );
    }

  