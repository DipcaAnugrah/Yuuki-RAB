/* KonstruksiPro v6 — Event Handlers & UI Utilities */
/* Depends on: data.js */

    // ═══════════════════════════════════════════════
    //  EVENT HANDLERS
    // ═══════════════════════════════════════════════
    // ── ROLE ACCESS CONFIG ───────────────────────────────────
    // Daftar halaman yang diizinkan per role
    const PAGE_ACCESS = {
      admin:   ['dashboard','proyek','boq','progress','termin','gantt','budget','audit','export','settings'],
      manager: ['dashboard','proyek','boq','progress','termin','gantt','budget','settings'],
      staff:   ['dashboard','boq','progress','settings'],
    };

    function canAccessPage(id) {
      const role = ST.currentRole || 'staff';
      const allowed = PAGE_ACCESS[role] || PAGE_ACCESS.staff;
      return allowed.includes(id);
    }

    function showPage(id, navEl) {
      // ── Role-based access guard ──
      if (!canAccessPage(id)) {
        toast('Anda tidak memiliki akses ke halaman ini', 'red');
        return;
      }
      showLoading();
      // Persist active page in sessionStorage
      try { sessionStorage.setItem('kp_activePage', id); } catch (e) { }
      setTimeout(() => {
        document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
        const pg = document.getElementById('page-' + id);
        if (pg) pg.classList.add('active');
        if (navEl) navEl.classList.add('active');
        const titles = { dashboard: 'Dashboard', proyek: 'Manajemen Proyek', boq: 'BOQ / RAB Detail', progress: 'Progress Fisik & Keuangan', termin: 'Termin & Pembayaran', gantt: 'Gantt Chart', budget: 'Budget & Variance', audit: 'Audit Trail', export: 'Export & Laporan', settings: 'Pengaturan' };
        document.getElementById('topbarTitle').textContent = titles[id] || id;
        // Keep role badge visible after navigation
        const tbBadge = document.getElementById('topbarRoleBadge');
        if (tbBadge && !tbBadge.textContent) {
          try {
            const _u = JSON.parse(sessionStorage.getItem('kp_user') || '{}');
            const _cfg = ROLE_CONFIG[_u.role] || ROLE_CONFIG.admin;
            tbBadge.textContent = _cfg.pillLabel;
          } catch(e) {}
        }
        hideLoading();
      }, 150);
    }

    function openDrilldown(name) {
      if (name === 'approval') renderApprDrilldown();
      document.getElementById('dd-' + name)?.classList.add('open');
      document.body.style.overflow = 'hidden';
    }
    function closeDrilldown(name) {
      document.getElementById('dd-' + name)?.classList.remove('open');
      document.body.style.overflow = '';
    }

    function filterTable(v, btn) {
      ST.tableFilter = v;
      document.querySelectorAll('#tableChips .chip').forEach(c => c.classList.remove('active'));
      if (btn) btn.classList.add('active');
      renderDashTable();
    }
    function resetFilter() { ST.tableFilter = 'all'; ST.filter.search = ''; const si = document.getElementById('searchInput'); if (si) si.value = ''; renderDashTable(); renderAllProj(); toast('Filter direset', 'blue') }

    let searchTimer;
    function handleSearch(q) {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => { ST.filter.search = q; renderDashTable(); renderAllProj(); }, 260);
    }

    function toggleChartView(view, btn) {
      document.getElementById('chartBar').style.display = view === 'bar' ? '' : 'none';
      document.getElementById('chartTbl').style.display = view === 'tbl' ? '' : 'none';
      document.querySelectorAll('.chart-hd .tab').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
    }

    function _executeApprove(id, fromDD) {
      const a = ST.approvals.find(x => x.id === id); if (!a || a.dismissed) return;
      a.dismissed = true;
      ['appr-' + id, 'appr-dd-' + id].forEach(elId => {
        const el = document.getElementById(elId);
        if (el) { el.style.transition = 'all .25s'; el.style.opacity = '0'; el.style.transform = 'translateX(20px)'; setTimeout(() => el.remove(), 260); }
      });
      toast('✓ Disetujui: ' + a.title.split('—')[0].trim(), 'green');
      updateApprCount();
      if (!fromDD) renderApprList('dashApprList');
    }
    function _executeReject(id, fromDD) {
      const a = ST.approvals.find(x => x.id === id); if (!a || a.dismissed) return;
      a.dismissed = true;
      ['appr-' + id, 'appr-dd-' + id].forEach(elId => {
        const el = document.getElementById(elId);
        if (el) { el.style.transition = 'all .25s'; el.style.opacity = '0'; el.style.transform = 'translateX(20px)'; setTimeout(() => el.remove(), 260); }
      });
      toast('✕ Ditolak: ' + a.title.split('—')[0].trim(), 'red');
      updateApprCount();
      if (!fromDD) renderApprList('dashApprList');
    }
    function doApprove(e, id, fromDD = false) {
      e.stopPropagation();
      const a = ST.approvals.find(x => x.id === id); if (!a || a.dismissed) return;
      const shortTitle = a.title.split('—')[0].trim();
      showConfirm(
        'Konfirmasi Persetujuan',
        `Anda akan menyetujui: <strong>${shortTitle}</strong><br><span style="font-size:12px;color:var(--tx3)">${a.meta}</span>`,
        'Setujui',
        'var(--green)',
        () => _executeApprove(id, fromDD)
      );
    }
    function doReject(e, id, fromDD = false) {
      e.stopPropagation();
      const a = ST.approvals.find(x => x.id === id); if (!a || a.dismissed) return;
      const shortTitle = a.title.split('—')[0].trim();
      showConfirm(
        'Konfirmasi Penolakan',
        `Anda akan menolak: <strong>${shortTitle}</strong><br><span style="font-size:12px;color:var(--tx3)">Aksi ini tidak dapat dibatalkan.</span>`,
        'Tolak',
        'var(--red)',
        () => _executeReject(id, fromDD)
      );
    }
    function updateApprCount() {
      const c = ST.pendingCount;
      ['kpiApprCount', 'kpiApprCountCard', 'notifBadge'].forEach(id => { const el = document.getElementById(id); if (el) el.textContent = c; });
      const pp = document.getElementById('pendingPill'); if (pp) pp.textContent = c + ' Pending';
      const al = document.getElementById('apprCountLink'); if (al) al.textContent = c + ' Pending →';
    }

    function dismissAlert(e, btn) {
      e.stopPropagation();
      const row = btn.closest('.alert-row'); if (!row) return;
      row.style.transition = 'all .22s'; row.style.opacity = '0'; row.style.height = row.offsetHeight + 'px';
      setTimeout(() => { row.style.height = '0'; row.style.margin = '0'; row.style.padding = '0'; row.style.border = 'none'; setTimeout(() => row.remove(), 200); }, 200);
    }

    function closeModal(id) { document.getElementById(id)?.classList.remove('show') }
    // ─── CONFIRM DIALOG ───────────────────────────
    function showConfirm(title, msg, confirmLabel, confirmColor, onConfirm) {
      let dlg = document.getElementById('confirmDialog');
      if (!dlg) {
        dlg = document.createElement('div'); dlg.id = 'confirmDialog';
        dlg.setAttribute('role', 'dialog'); dlg.setAttribute('aria-modal', 'true');
        dlg.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:9998;display:flex;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(3px)';
        document.body.appendChild(dlg);
      }
      dlg.innerHTML = `<div style="background:var(--bg);border:1px solid var(--border2);border-radius:var(--r-lg);box-shadow:var(--sh3);width:100%;max-width:400px;animation:fadeUp .18s ease">
    <div style="padding:18px 22px 14px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px">
      <div style="width:32px;height:32px;border-radius:50%;background:rgba(0,0,0,.07);display:flex;align-items:center;justify-content:center">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="${confirmColor}" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
      </div>
      <div style="font-family:var(--ff-head);font-size:15px;font-weight:700;color:var(--tx)">${title}</div>
    </div>
    <div style="padding:16px 22px;font-size:13px;color:var(--tx2);line-height:1.6">${msg}</div>
    <div style="padding:12px 22px 18px;display:flex;gap:8px;justify-content:flex-end">
      <button class="btn btn-ghost" onclick="document.getElementById('confirmDialog').remove()" style="font-size:13px">Batal</button>
      <button class="btn btn-primary" style="background:${confirmColor};font-size:13px" onclick="document.getElementById('confirmDialog').remove();(${onConfirm.toString()})()">
        ${confirmLabel}
      </button>
    </div>
  </div>`;
      dlg.style.display = 'flex';
      dlg.onclick = e => { if (e.target === dlg) dlg.remove() };
    }
    document.querySelectorAll('.modal-overlay').forEach(m => m.addEventListener('click', e => { if (e.target === m) m.classList.remove('show') }));
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') { closeModal('projModal'); closeModal('kpiModal'); closeDrilldown('approval'); closeDrilldown('project'); }
    });

    // ─── ERROR & SKELETON UTILITIES ────────────────
    function errorState(msg = 'Gagal memuat data', retryFn = null) {
      return `<div class="error-state">
    <div class="error-icon">⚠️</div>
    <div class="error-title">Terjadi Kesalahan</div>
    <div class="error-desc">${msg}</div>
    ${retryFn ? `<button class="error-retry" onclick="(${retryFn.toString()})()">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/></svg>
      Coba Lagi
    </button>`: ''}
  </div>`;
    }

    function skeletonRows(n = 3) {
      return Array.from({ length: n }, () => `<div class="skel-row">
    <div class="skeleton skel-circle"></div>
    <div style="flex:1;display:flex;flex-direction:column;gap:6px">
      <div class="skeleton skel-line" style="width:60%"></div>
      <div class="skeleton skel-line" style="width:40%;height:10px"></div>
    </div>
    <div class="skeleton skel-line" style="width:50px"></div>
  </div>`).join('');
    }

    // ─── UTILITIES ────────────────────────────────
    const TOAST_ICONS = {
      green: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>`,
      red: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>`,
      amber: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>`,
      blue: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`,
    };
    const TOAST_MAX = 3;
    function toast(msg, type = 'blue') {
      const stack = document.getElementById('toastStack');
      // Remove oldest if at max
      while (stack.children.length >= TOAST_MAX) {
        const oldest = stack.firstChild;
        oldest.classList.remove('show');
        setTimeout(() => oldest.remove(), 280);
        break;
      }
      const t = document.createElement('div');
      t.className = `toast ${type}`;
      t.innerHTML = `${TOAST_ICONS[type] || TOAST_ICONS.blue}<span style="flex:1">${msg}</span><button onclick="this.closest('.toast').classList.remove('show');setTimeout(()=>this.closest('.toast').remove(),300)" style="background:none;border:none;cursor:pointer;opacity:.45;padding:0 2px;font-size:14px;line-height:1;color:inherit" aria-label="Tutup notifikasi">✕</button>`;
      stack.appendChild(t);
      setTimeout(() => t.classList.add('show'), 10);
      const timer = setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300) }, 4500);
      t._timer = timer;
    }
    function showLoading(msg = 'Memuat data...') {
      const overlay = document.getElementById('loadingOverlay');
      const txt = overlay.querySelector('.loading-txt');
      if (txt) txt.textContent = msg;
      overlay.classList.add('show');
    }
    function hideLoading() { document.getElementById('loadingOverlay').classList.remove('show') }
    function refreshDashboard() { showLoading('Menyegarkan data...'); setTimeout(() => { hideLoading(); toast('Data berhasil diperbarui', 'green') }, 850) }
    function simulateExport(lbl) { showLoading(`Menyiapkan ${lbl}...`); setTimeout(() => { hideLoading(); toast(`${lbl} berhasil diunduh`, 'green') }, 1100) }
