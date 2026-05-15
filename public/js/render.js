/* KonstruksiPro v6 — Render: Table · Projects · Approval · BOQ */
/* Depends on: data.js */

    // ═══════════════════════════════════════════════
    //  ROLE SWITCHING
    // ═══════════════════════════════════════════════
    const ROLE_CONFIG = {
      admin: { name: 'Andi Rachman', init: 'AR', title: 'Project Director', pill: 'role-admin', pillLabel: 'Admin', cta: 'Proyek Baru' },
      manager: { name: 'Dian Kusuma', init: 'DK', title: 'Project Manager', pill: 'role-manager', pillLabel: 'Manager', cta: 'Update Progress' },
      staff: { name: 'Roni Firmansyah', init: 'RF', title: 'Site Engineer', pill: 'role-staff', pillLabel: 'Staff', cta: 'Ajukan Request' },
    };

    function switchRoleMode(role, btn) {
      // Role switching dinonaktifkan — role dikontrol oleh session auth
      // Fungsi ini dipertahankan untuk kompatibilitas tapi tidak digunakan dari UI
      ST.currentRole = role;
      // Update button states
      document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
      if (btn) btn.classList.add('active');
      // Update body class for CSS visibility
      document.body.className = 'role-' + role;
      // Update user info
      const cfg = ROLE_CONFIG[role];
      document.getElementById('avatarEl').textContent = cfg.init;
      document.getElementById('userNameEl').textContent = cfg.name;
      const pill = document.getElementById('userRolePillEl');
      pill.className = 'role-pill ' + cfg.pill;
      pill.textContent = cfg.pillLabel;
      // Update settings page pill
      const sp = document.getElementById('settRolePill');
      if (sp) { sp.className = 'role-pill ' + cfg.pill; sp.textContent = cfg.pillLabel + (role === 'admin' ? ' — Akses Penuh' : role === 'manager' ? ' — Akses Terbatas' : ' — Input Only') }

      // Toast with role description
      const desc = {
        admin: 'Akses penuh: tambah proyek, edit BOQ, audit trail, export semua laporan',
        manager: 'Akses menengah: update progress, ajukan termin, approve request',
        staff: 'Akses terbatas: input data lapangan, lihat BOQ, ajukan request perubahan',
      };
      toast(`Mode ${cfg.pillLabel}: ${desc[role]}`, 'blue');
    }

    // ═══════════════════════════════════════════════
    //  RENDER: DASHBOARD TABLE
    // ═══════════════════════════════════════════════
    const DASH_PAGE_SIZE = 6;
    let dashPage = 0;

    function renderDashTable() {
      const tbody = document.getElementById('dashTableBody');
      const empty = document.getElementById('dashTableEmpty');
      const data = sel.tableProjects();
      if (!tbody) return;
      if (!data.length) { tbody.innerHTML = ''; empty.style.display = 'block'; updateDashPager(0, 0); return; }
      empty.style.display = 'none';
      const totalPages = Math.ceil(data.length / DASH_PAGE_SIZE);
      if (dashPage >= totalPages) dashPage = Math.max(0, totalPages - 1);
      const paged = data.slice(dashPage * DASH_PAGE_SIZE, (dashPage + 1) * DASH_PAGE_SIZE);
      tbody.innerHTML = paged.map(p => {
        const over = p.real > p.kontrak;
        const bc = over ? 'var(--red)' : p.status === 'done' ? 'var(--green)' : 'var(--blue)';
        return `<tr onclick="openProjDrilldown(${p.id})" tabindex="0">
      <td><div style="font-weight:600;color:var(--tx)">${p.name}</div><div style="font-size:10.5px;color:var(--tx3);margin-top:1px">${p.pm} · ${p.tipe}</div></td>
      <td><span class="status-pill ${SP[p.status]}">${SL[p.status]}</span></td>
      <td style="min-width:90px">
        <div style="font-size:10.5px;color:var(--tx3);margin-bottom:3px">${p.prog}%</div>
        <div class="prog-bar"><div class="prog-fill" style="width:${p.prog}%;background:${bc}"></div></div>
      </td>
      <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;color:${over ? 'var(--red)' : 'var(--green)'};font-weight:700">
        ${over ? '−' : '+'}Rp ${Math.abs(p.kontrak - p.real).toFixed(1)}M
      </td>
    </tr>`;
      }).join('');
      updateDashPager(data.length, totalPages);
    }

    function updateDashPager(total, pages) {
      const el = document.getElementById('dashPager');
      if (!el) return;
      if (pages <= 1) { el.style.display = 'none'; return; }
      el.style.display = 'flex';
      el.innerHTML = `<span style="font-size:12px;color:var(--tx3);margin-right:auto">Halaman ${dashPage + 1} dari ${pages} · ${total} proyek</span>
    <button class="btn btn-ghost" style="padding:5px 10px;font-size:12px" ${dashPage === 0 ? 'disabled' : ''} onclick="dashPage--;renderDashTable()">← Prev</button>
    <button class="btn btn-ghost" style="padding:5px 10px;font-size:12px" ${dashPage >= pages - 1 ? 'disabled' : ''} onclick="dashPage++;renderDashTable()">Next →</button>`;
    }

    // ═══════════════════════════════════════════════
    //  RENDER: ALL PROJECTS
    // ═══════════════════════════════════════════════
    function renderAllProj() {
      const tbody = document.getElementById('allProjBody');
      if (!tbody) return;
      const data = sel.projects();
      if (!data.length) {
        tbody.innerHTML = `<tr><td colspan="8"><div class="empty-state"><div class="empty-icon">📋</div><div class="empty-title">Tidak ada proyek</div><div class="empty-desc">Coba ubah filter atau kata kunci pencarian</div><button class="empty-btn" onclick="resetFilter()">Reset Filter</button></div></td></tr>`;
        return;
      }
      tbody.innerHTML = data.map(p => {
        const over = p.real > p.kontrak;
        return `<tr onclick="openProjDrilldown(${p.id})" tabindex="0">
      <td><div style="font-weight:600;color:var(--tx)">${p.name}</div><div style="font-size:10.5px;color:var(--tx3)">${p.lokasi}</div></td>
      <td style="color:var(--tx2)">${p.pm}</td>
      <td><span style="font-size:11px;color:var(--tx3)">${p.tipe}</span></td>
      <td><span class="status-pill ${SP[p.status]}">${SL[p.status]}</span></td>
      <td style="min-width:90px"><div style="font-size:10px;color:var(--tx3);margin-bottom:3px">${p.prog}%</div><div class="prog-bar" style="width:80px"><div class="prog-fill" style="width:${p.prog}%;background:${over ? 'var(--red)' : 'var(--blue)'}"></div></div></td>
      <td style="text-align:right;font-family:var(--ff-mono);font-size:12px">${fmt(p.kontrak)}</td>
      <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;color:${over ? 'var(--red)' : 'var(--tx2)'}">${fmt(p.real)}</td>
      <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;color:${over ? 'var(--red)' : 'var(--green)'};font-weight:700">${over ? '−' : '+'}Rp ${Math.abs(p.kontrak - p.real).toFixed(1)}M</td>
    </tr>`;
      }).join('');
    }

    // ═══════════════════════════════════════════════
    //  RENDER: APPROVAL LIST
    // ═══════════════════════════════════════════════
    function renderApprList(containerId) {
      const el = document.getElementById(containerId);
      const emptyEl = document.getElementById('dashApprEmpty');
      if (!el) return;
      const active = sel.pendingApprovals();
      if (!active.length) { el.innerHTML = ''; if (emptyEl) emptyEl.style.display = 'block'; return; }
      if (emptyEl) emptyEl.style.display = 'none';
      el.innerHTML = active.slice(0, 5).map(a => `
    <div class="appr-item" id="appr-${a.id}">
      <div class="appr-icon-wrap" style="background:${IB[a.type]}">
        <svg viewBox="0 0 24 24" fill="none" stroke="${IC[a.type]}" stroke-width="1.8">${ISVG[a.type]}</svg>
      </div>
      <div class="appr-body">
        <div class="appr-title">${a.title}</div>
        <div class="appr-meta">${a.meta}</div>
        <span class="appr-priority prio-${a.priority === 'high' ? 'high' : a.priority === 'medium' ? 'med' : 'low'}">${a.priority.toUpperCase()}</span>
      </div>
      <div class="appr-btns">
        <button class="appr-btn approve" onclick="doApprove(event,${a.id})" aria-label="Setujui: ${a.title.split('—')[0].trim()}" title="Setujui">✓</button>
        <button class="appr-btn reject" onclick="doReject(event,${a.id})" aria-label="Tolak: ${a.title.split('—')[0].trim()}" title="Tolak">✕</button>
      </div>
    </div>`).join('');
    }

    // ═══════════════════════════════════════════════
    //  RENDER: BOQ PAGE (KRITIS)
    // ═══════════════════════════════════════════════
    function initBOQProjGrid() {
      const grid = document.getElementById('boqProjGrid');
      if (!grid) return;
      grid.innerHTML = SRC.projects.map(p => {
        const over = p.real > p.kontrak;
        const hasRab = !!SRC.rab[p.id];
        return `<div class="boq-proj-card" id="boqCard-${p.id}" onclick="selectBOQProj(${p.id})" tabindex="0">
      <div class="boq-proj-card-name">${p.name}</div>
      <div class="boq-proj-card-sub">${p.pm} · ${p.tipe}</div>
      <div class="boq-proj-card-badge">
        ${hasRab
            ? `<span class="deviation-badge ${over ? 'dev-over' : 'dev-ok'}" style="font-size:10px">${over ? 'Over' : 'Under'} Budget</span>`
            : `<span class="deviation-badge dev-warn" style="font-size:10px">Data Belum Lengkap</span>`}
      </div>
    </div>`;
      }).join('');
    }

    function selectBOQProj(projId) {
      document.querySelectorAll('.boq-proj-card').forEach(c => c.classList.remove('selected'));
      const card = document.getElementById('boqCard-' + projId);
      if (card) card.classList.add('selected');
      renderBOQTable(projId);
    }

    function renderBOQTable(projId) {
      const id = parseInt(projId);
      const body = document.getElementById('boqBody');
      const strip = document.getElementById('boqSummaryStrip');
      if (!body) return;

      const rab = SRC.rab[id];
      const proj = SRC.projects.find(p => p.id === id);

      if (!rab || !proj) {
        body.innerHTML = `<tr><td colspan="9">
      <div class="empty-state">
        <div class="empty-icon">📄</div>
        <div class="empty-title">BOQ belum tersedia untuk proyek ini</div>
        <div class="empty-desc">Data sedang dalam proses input. Silakan tambahkan item pekerjaan.</div>
${ST.currentRole === 'admin' ? `<button class="empty-btn" onclick="openModal('tambahItem')">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
          Tambah Item BOQ
        </button>` : `<p style="font-size:12px;color:var(--tx3);margin-top:6px">Hubungi Admin untuk menambahkan item BOQ.</p>`}
      </div>
    </td></tr>`;
        if (strip) strip.style.display = 'none';
        return;
      }

      let grandTotal = 0, grandReal = 0;
      rab.forEach(div => div.items.forEach(item => { grandTotal += item.vol * item.hsat; grandReal += item.real; }));
      const over = grandReal > grandTotal;
      const serapan = grandTotal > 0 ? Math.round(grandReal / grandTotal * 100) : 0;

      // Update summary strip
      if (strip) {
        strip.style.display = 'flex';
        document.getElementById('boqTotalRAB').textContent = fmtRp(grandTotal);
        const realEl = document.getElementById('boqTotalReal');
        realEl.textContent = fmtRp(grandReal);
        realEl.className = 'boq-sum-val ' + (over ? 'over' : 'ok');
        const devEl = document.getElementById('boqDeviasi');
        devEl.textContent = (over ? '−' : '+') + 'Rp ' + Math.abs(grandTotal - grandReal).toLocaleString('id-ID');
        devEl.className = 'boq-sum-val ' + (over ? 'over' : 'ok');
        document.getElementById('boqSerapan').textContent = serapan + '%';
        document.getElementById('boqStatusBadge').innerHTML = `<span class="deviation-badge ${over ? 'dev-over' : 'dev-ok'}">${over ? '⚠ Over Budget' : '✓ Under Budget'}</span>`;
      }

      // Build table
      let html = '';
      const isAdmin = ST.currentRole === 'admin';
      rab.forEach(div => {
        let divTotal = 0, divReal = 0;
        div.items.forEach(i => { divTotal += i.vol * i.hsat; divReal += i.real; });
        const divOver = divReal > divTotal;
        const divId = 'div_' + div.divisi.replace(/\W/g, '_');

        html += `<tr class="boq-section-hd" onclick="toggleBOQDiv(this,'${divId}')">
      <td colspan="9" style="padding:0">
        <div style="display:flex;align-items:center;gap:9px;padding:10px 16px;background:var(--bg3);border-top:2px solid var(--border2);cursor:pointer;user-select:none">
          <svg class="boq-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="transform:rotate(90deg);transition:transform .2s;color:var(--tx3)"><polyline points="9 18 15 12 9 6"/></svg>
          <span class="boq-divisi">${div.divisi}</span>
          <span class="boq-divisi-pct">${Math.round(divReal / divTotal * 100)}% terserap</span>
          <span style="margin-left:auto;font-family:var(--ff-mono);font-size:12px;font-weight:700;color:${divOver ? 'var(--red)' : 'var(--green)'}">${fmtRp(divReal)}</span>
          <span style="font-size:10.5px;color:var(--tx3)">/ ${fmtRp(divTotal)}</span>
        </div>
      </td>
    </tr>
    <tbody id="${divId}" style="display:table-row-group">`;

        div.items.forEach(item => {
          const subtot = item.vol * item.hsat;
          const itemOver = item.real > subtot && subtot > 0;
          const noReal = item.real === 0;
          html += `<tr class="boq-item-row">
        <td class="boq-no">${item.no}</td>
        <td class="boq-uraian">${item.uraian}${item.sub ? `<small>${item.sub}</small>` : ''}</td>
        <td class="boq-num" style="text-align:right">${item.vol.toLocaleString('id-ID')}</td>
        <td style="font-size:12px;color:var(--tx3)">${item.sat}</td>
        <td class="boq-num" style="text-align:right;color:var(--tx2)">${fmtRp(item.hsat)}</td>
        <td class="boq-num" style="text-align:right">${fmtRp(subtot)}</td>
        <td class="boq-num ${itemOver ? 'over-text' : noReal ? '' : 'ok-text'}" style="text-align:right">
          ${noReal ? `<span style="color:var(--tx4);font-size:10.5px;font-style:italic">Belum dikerjakan</span>` : fmtRp(item.real)}
        </td>
        <td class="boq-num ${itemOver ? 'over-text' : 'ok-text'}" style="text-align:right;font-weight:700">
          ${noReal ? '—' : subtot === 0 ? '—' : `${itemOver ? '−' : '+'}${fmtRp(Math.abs(subtot - item.real))}`}
        </td>
        ${isAdmin ? `<td style="text-align:center;padding:0 8px">
          <button onclick="toast('Edit item ${item.no}...','amber')" style="padding:3px 7px;background:none;border:1px solid var(--border);border-radius:4px;cursor:pointer;color:var(--tx3);font-size:10px;transition:all .15s" onmouseover="this.style.borderColor='var(--brand)';this.style.color='var(--brand)'" onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--tx3)'">Edit</button>
        </td>`: '<td class="admin-only" style="display:none"></td>'}
      </tr>`;
        });
        html += '</tbody>';
      });
      body.innerHTML = html;
    }

    function toggleBOQDiv(hdEl, id) {
      const tbody = document.getElementById(id);
      if (!tbody) return;
      const open = tbody.style.display !== 'none';
      tbody.style.display = open ? 'none' : 'table-row-group';
      const arrow = hdEl.querySelector('.boq-arrow');
      if (arrow) arrow.style.transform = open ? 'rotate(0deg)' : 'rotate(90deg)';
    }
