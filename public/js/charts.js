/* KonstruksiPro v6 — Render: Charts · Gantt · Budget · Termin · Drilldown */
/* Depends on: data.js, render.js */

    // ═══════════════════════════════════════════════
    //  RENDER: BAR CHART
    // ═══════════════════════════════════════════════
    function renderBarChart() {
      const el = document.getElementById('barChartEl');
      const tb = document.getElementById('chartTblBody');
      if (!el) return;
      const max = Math.max(...SRC.projects.map(p => Math.max(p.kontrak, p.real)));
      el.innerHTML = SRC.projects.slice(0, 6).map(p => {
        const kH = (p.kontrak / max) * 110; const rH = (p.real / max) * 110;
        const over = p.real > p.kontrak;
        const short = p.name.split(' ').slice(0, 2).join(' ');
        return `<div class="bar-group">
      <div class="bar-pair">
        <div class="bar" style="height:${kH}px;background:var(--brand);opacity:.45" title="${p.name}: Kontrak ${fmt(p.kontrak)}"></div>
        <div class="bar" style="height:${rH}px;background:${over ? 'var(--red)' : 'var(--blue)'}" title="${p.name}: Realisasi ${fmt(p.real)}"></div>
      </div>
      <div class="bar-lbl">${short}</div>
    </div>`;
      }).join('');
      if (tb) tb.innerHTML = SRC.projects.map(p => {
        const over = p.real > p.kontrak;
        return `<tr>
      <td>${p.name}</td>
      <td style="text-align:right;font-family:var(--ff-mono);font-size:12px">${p.kontrak}</td>
      <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;color:${over ? 'var(--red)' : 'var(--tx2)'}">${p.real}</td>
      <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;color:${over ? 'var(--red)' : 'var(--green)'}">
        ${over ? '−' : '+'}${Math.abs(p.kontrak - p.real).toFixed(1)}M
      </td>
    </tr>`;
      }).join('');
    }

    // ═══════════════════════════════════════════════
    //  RENDER: DONUT
    // ═══════════════════════════════════════════════
    function renderDonut() {
      const svg = document.getElementById('donutSvg');
      const leg = document.getElementById('donutLegend');
      if (!svg) return;
      const segs = [
        { lbl: 'Berjalan', count: SRC.projects.filter(p => p.status === 'progress').length, c: 'var(--blue)' },
        { lbl: 'Planning', count: SRC.projects.filter(p => p.status === 'planning').length, c: 'var(--amber)' },
        { lbl: 'Selesai', count: SRC.projects.filter(p => p.status === 'done').length, c: 'var(--green)' },
        { lbl: 'On Hold', count: SRC.projects.filter(p => p.status === 'hold').length, c: 'var(--tx4)' },
      ];
      const total = segs.reduce((s, g) => s + g.count, 0);
      const r = 40, circ = 2 * Math.PI * r; let off = 0;
      svg.innerHTML = segs.map(g => {
        const d = (g.count / total) * circ; const gap = circ - d;
        const el = `<circle cx="50" cy="50" r="${r}" fill="none" stroke="${g.c}" stroke-width="15" stroke-dasharray="${d} ${gap}" stroke-dashoffset="${-off}" stroke-linecap="round"/>`;
        off += d; return el;
      }).join('');
      if (leg) leg.innerHTML = segs.map(g => `<div class="donut-row"><div class="donut-dot" style="background:${g.c}"></div><div class="donut-name">${g.lbl}</div><div class="donut-val">${g.count}</div></div>`).join('');
    }

    // ═══════════════════════════════════════════════
    //  RENDER: PROGRESS FISIK & KEUANGAN
    // ═══════════════════════════════════════════════
    function renderPFK() {
      const grid = document.getElementById('pfkGrid');
      if (!grid) return;
      const actives = SRC.projects.filter(p => p.status === 'progress' || p.status === 'planning');
      if (!actives.length) {
        grid.innerHTML = `<div class="empty-state" style="grid-column:1/-1"><div class="empty-icon">📊</div><div class="empty-title">Tidak ada proyek aktif</div></div>`;
        return;
      }
      grid.innerHTML = actives.map(p => {
        const serapan = Math.round(p.real / p.kontrak * 100);
        const devPfk = p.prog - serapan;
        const devClass = devPfk < -10 ? 'dev-over' : devPfk > 10 ? 'dev-ok' : 'dev-warn';
        const devLabel = devPfk < -10 ? `Fisik tertinggal ${Math.abs(devPfk)}% dari anggaran` : devPfk > 10 ? `Fisik lebih cepat ${devPfk}% dari anggaran` : 'Progress & anggaran seimbang';
        const physC = p.prog < serapan ? 'var(--amber)' : 'var(--green)';
        return `<div class="pfk-card">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px">
        <div>
          <div class="pfk-title">${p.name}</div>
          <div style="font-size:11px;color:var(--tx3)">${p.pm} · ${p.tipe}</div>
        </div>
        <span class="status-pill ${SP[p.status]}">${SL[p.status]}</span>
      </div>
      <div class="pfk-metric-row">
        <div class="pfk-label">🏗️ Progress Fisik</div>
        <div class="pfk-bar-track"><div class="pfk-bar-fill" style="width:${p.prog}%;background:${physC}"></div></div>
        <div class="pfk-pct" style="color:${physC}">${p.prog}%</div>
      </div>
      <div class="pfk-metric-row">
        <div class="pfk-label">💰 Serapan Anggaran</div>
        <div class="pfk-bar-track"><div class="pfk-bar-fill" style="width:${Math.min(serapan, 100)}%;background:var(--brand)"></div></div>
        <div class="pfk-pct">${serapan}%</div>
      </div>
      <div style="margin-top:10px;display:flex;align-items:center;gap:8px;flex-wrap:wrap">
        <span class="deviation-badge ${devClass}">Δ ${devPfk > 0 ? '+' : ''}${devPfk}%</span>
        <span style="font-size:11px;color:var(--tx3)">${devLabel}</span>
      </div>
      <div style="margin-top:10px;font-size:11.5px;color:var(--tx3);display:flex;gap:12px;flex-wrap:wrap">
        <span>Kontrak: <strong style="color:var(--tx);font-family:var(--ff-mono)">${fmt(p.kontrak)}</strong></span>
        <span>Realisasi: <strong style="color:${p.real > p.kontrak ? 'var(--red)' : 'var(--blue)'};font-family:var(--ff-mono)">${fmt(p.real)}</strong></span>
      </div>
      <div style="margin-top:12px;display:flex;gap:6px">
        <button class="btn-cta-secondary" style="font-size:11px;padding:5px 10px" onclick="openProjDrilldown(${p.id})">Detail →</button>
        <button class="btn-cta-secondary manager-only admin-only" style="font-size:11px;padding:5px 10px;display:inline-flex" onclick="toast('Update progress ${p.name}...','blue')">Update</button>
      </div>
    </div>`;
      }).join('');
    }

    // ═══════════════════════════════════════════════
    //  RENDER: S-CURVE
    // ═══════════════════════════════════════════════
    function renderSCurve() {
      const svg = document.getElementById('scurveSvg');
      if (!svg) return;
      const W = 700, H = 200, px = 40, py = 20;
      const plan = [0, 3, 8, 16, 27, 40, 54, 66, 76, 83, 89, 94, 100];
      const act = [0, 2, 7, 14, 24, 36, 50, 60, 70, 76, 79];
      const tx = (i, len) => px + (i / (len - 1)) * (W - px * 2);
      const ty = v => H - py - (v / 100) * (H - py * 2);
      const poly = (pts, col, dashed = false) => {
        const d = pts.map((v, i) => `${tx(i, pts.length)},${ty(v)}`).join(' ');
        return `<polyline points="${d}" fill="none" stroke="${col}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" ${dashed ? 'stroke-dasharray="6,4"' : ''}/>`;
      };
      let grid = '';
      for (let v = 0; v <= 100; v += 25) { const y = ty(v); grid += `<line x1="${px}" y1="${y}" x2="${W - px}" y2="${y}" stroke="rgba(124,86,48,.06)" stroke-width="1"/><text x="${px - 5}" y="${y + 4}" text-anchor="end" fill="var(--tx4)" font-size="9" font-family="JetBrains Mono">${v}%</text>`; }
      svg.innerHTML = grid + poly(plan, 'rgba(124,86,48,.35)', true) + poly(act, 'var(--brand)')
        + act.map((v, i) => `<circle cx="${tx(i, act.length)}" cy="${ty(v)}" r="3.5" fill="var(--brand)" stroke="#fff" stroke-width="1.5"/>`).join('')
        + `<text x="${tx(act.length - 1, act.length) + 8}" y="${ty(act[act.length - 1]) + 4}" fill="var(--brand)" font-size="10" font-family="JetBrains Mono" font-weight="600">${act[act.length - 1]}%</text>`;
    }

    // ═══════════════════════════════════════════════
    //  RENDER: GANTT
    // ═══════════════════════════════════════════════
    function renderGantt() {
      const wrap = document.getElementById('ganttWrap');
      if (!wrap) return;
      const todayPct = 33; // ~Apr 20 in Apr-Sep range
      wrap.innerHTML = SRC.projects.map(p => `
    <div class="gantt-row-item">
      <div class="gantt-label-col" title="${p.name}">${p.name.split(' ').slice(0, 3).join(' ')}</div>
      <div class="gantt-track">
        <div class="gantt-today" style="left:${todayPct}%"></div>
        <div class="gantt-bar" style="width:${p.ganttW}%;margin-left:${p.startPct}%;background:${p.ganttC}" title="${p.name}">
          ${p.ganttW > 15 ? p.name.split(' ')[0] : ''}
        </div>
      </div>
    </div>`).join('');
    }

    // ═══════════════════════════════════════════════
    //  RENDER: BUDGET
    // ═══════════════════════════════════════════════
    function renderBudget() {
      const sumGrid = document.getElementById('budgetSummGrid');
      const tbody = document.getElementById('budgetBody');
      if (sumGrid) {
        const tot = SRC.projects.reduce((s, p) => s + p.kontrak, 0).toFixed(1);
        const real = SRC.projects.reduce((s, p) => s + p.real, 0).toFixed(1);
        const sisa = (tot - real).toFixed(1);
        const over = SRC.projects.filter(p => p.real > p.kontrak).length;
        [[`Rp ${tot}M`, 'Total Nilai Kontrak', 'var(--brand)', null],
        [`Rp ${real}M`, 'Terserap', 'var(--blue)', null],
        [`Rp ${sisa}M`, 'Sisa Budget', 'var(--green)', null],
        [`${over} Proyek`, 'Over Budget', 'var(--red)', null]].forEach(([v, l, c]) => {
          const d = document.createElement('div');
          d.className = 'chart-card'; d.style.padding = '16px';
          d.innerHTML = `<div style="font-size:9.5px;text-transform:uppercase;letter-spacing:.1em;color:var(--tx3);font-weight:700;margin-bottom:8px">${l}</div><div style="font-family:var(--ff-head);font-size:21px;font-weight:700;color:${c}">${v}</div>`;
          sumGrid.appendChild(d);
        });
      }
      if (tbody) {
        tbody.innerHTML = SRC.projects.map(p => {
          const pct = Math.round(p.real / p.kontrak * 100);
          const over = p.real > p.kontrak;
          const barC = over ? 'var(--red)' : pct > 80 ? 'var(--amber)' : 'var(--green)';
          const sc = over ? 'sp-hold' : pct > 80 ? 'sp-planning' : 'sp-progress';
          const sl = over ? 'Over Budget' : pct > 80 ? 'Warning' : 'Normal';
          return `<tr onclick="openProjDrilldown(${p.id})" tabindex="0">
        <td><div style="font-weight:600;color:var(--tx)">${p.name}</div></td>
        <td style="text-align:right;font-family:var(--ff-mono);font-size:12px">${fmt(p.kontrak)}</td>
        <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;color:${over ? 'var(--red)' : 'var(--tx2)'}">${fmt(p.real)}</td>
        <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;color:${over ? 'var(--red)' : 'var(--green)'};font-weight:700">
          ${over ? '−' : '+'}Rp ${Math.abs(p.kontrak - p.real).toFixed(1)}M
        </td>
        <td>
          <div class="prog-bar" style="width:80px;margin-bottom:3px"><div class="prog-fill" style="width:${Math.min(pct, 100)}%;background:${barC}"></div></div>
          <div style="font-size:10px;color:var(--tx3);font-family:var(--ff-mono)">${pct}%</div>
        </td>
        <td><span class="status-pill ${sc}">${sl}</span></td>
      </tr>`;
        }).join('');
      }
    }

    // ═══════════════════════════════════════════════
    //  RENDER: TERMIN
    // ═══════════════════════════════════════════════
    function renderTermin() {
      const el = document.getElementById('terminContent');
      if (!el) return;
      const retensiList = SRC.projects.filter(p => p.status === 'done' || p.prog >= 95);
      const retensiTotal = retensiList.reduce((s, p) => s + p.kontrak * p.retensiPct / 100, 0);
      let html = `<div class="retensi-bar">
    <div class="retensi-bar-hd"><span class="retensi-lbl">💼 Total Retensi Tertahan</span><span class="retensi-val">Rp ${retensiTotal.toFixed(2)}M</span></div>
    <div class="retensi-track"><div class="retensi-fill" style="width:${Math.min(retensiList.length / SRC.projects.length * 100, 100)}%"></div></div>
    <div style="font-size:11px;color:var(--tx3);margin-top:6px">Dari ${retensiList.length} proyek · Dapat diklaim setelah masa pemeliharaan</div>
  </div>`;
      SRC.termin.forEach(t => {
        const proj = SRC.projects.find(p => p.id === t.projId); if (!proj) return;
        html += `<div class="card" style="margin-bottom:13px;overflow:hidden">
      <div style="padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
        <div>
          <div style="font-family:var(--ff-head);font-size:14px;font-weight:700;color:var(--tx)">${t.projName}</div>
          <div style="font-size:11.5px;color:var(--tx3);margin-top:2px">${proj.client} · Nilai Kontrak ${fmt(proj.kontrak)}</div>
        </div>
        <span class="status-pill ${SP[proj.status]}">${SL[proj.status]} — ${proj.prog}%</span>
      </div>
      <div>`;
        t.items.forEach(item => {
          const val = proj.kontrak * item.pct / 100;
          const isPaid = item.status === 'paid', isPend = item.status === 'pending';
          html += `<div class="termin-row">
        <div class="termin-no ${isPaid ? 'paid' : isPend ? 'current' : ''}">${item.no}</div>
        <div class="termin-body">
          <div class="termin-name">${item.nama} <span style="font-family:var(--ff-mono);font-size:10.5px;color:var(--tx3)">(${item.pct}%)</span></div>
          <div class="termin-cond">${item.syarat}${item.tgl ? ` · Dibayar: ${item.tgl}` : ''}</div>
        </div>
        <div style="text-align:right;display:flex;flex-direction:column;align-items:flex-end;gap:5px">
          <div class="termin-val" style="color:${isPaid ? 'var(--green)' : isPend ? 'var(--amber)' : 'var(--tx3)'}">${fmt(val)}</div>
          <span class="termin-status-pill ${isPaid ? 'ts-paid' : isPend ? 'ts-pending' : 'ts-locked'}">
            ${isPaid ? '✓ Lunas' : isPend ? '⏳ Siap Diajukan' : '🔒 Terkunci'}
          </span>
          ${isPend ? `<button class="btn-cta-primary" style="font-size:10.5px;padding:5px 10px;margin-top:2px" onclick="toast('Mengajukan ${item.nama}...','amber')">Ajukan Termin</button>` : ''}
        </div>
      </div>`;
        });
        html += '</div></div>';
      });
      el.innerHTML = html;
    }

    // ═══════════════════════════════════════════════
    //  RENDER: AUDIT
    // ═══════════════════════════════════════════════
    function renderAudit() {
      const el = document.getElementById('auditList');
      if (!el) return;
      el.innerHTML = SRC.auditLog.map(e => `
    <div class="audit-item">
      <div class="audit-dot" style="background:${e.color}"></div>
      <div class="audit-body">
        <div class="audit-action">${e.action}</div>
        <div class="audit-who">${e.who} <span class="role-pill role-${e.role}">${e.role.charAt(0).toUpperCase() + e.role.slice(1)}</span></div>
      </div>
      <div class="audit-time">${e.tgl}</div>
    </div>`).join('');
    }

    // ═══════════════════════════════════════════════
    //  RENDER: DRILLDOWN APPROVAL
    // ═══════════════════════════════════════════════
    function renderApprDrilldown() {
      const body = document.getElementById('dd-approval-body');
      if (!body) return;
      const active = sel.pendingApprovals();
      if (!active.length) { body.innerHTML = `<div class="empty-state"><div class="empty-icon">✅</div><div class="empty-title">Semua beres!</div><div class="empty-desc">Tidak ada approval yang menunggu</div></div>`; return; }
      body.innerHTML = `<div style="display:flex;flex-direction:column;gap:10px">` + active.map(a => `
    <div id="appr-dd-${a.id}" class="card" style="padding:16px 18px;display:flex;align-items:flex-start;gap:13px;border-left:3px solid ${IC[a.type]}">
      <div class="appr-icon-wrap" style="background:${IB[a.type]};width:38px;height:38px">
        <svg viewBox="0 0 24 24" fill="none" stroke="${IC[a.type]}" stroke-width="1.8">${ISVG[a.type]}</svg>
      </div>
      <div style="flex:1">
        <div style="font-family:var(--ff-head);font-size:14px;font-weight:700;color:var(--tx);margin-bottom:4px">${a.title}</div>
        <div style="font-size:12px;color:var(--tx3);margin-bottom:7px">${a.meta}</div>
        <span class="appr-priority prio-${a.priority === 'high' ? 'high' : a.priority === 'medium' ? 'med' : 'low'}">${a.priority.toUpperCase()} PRIORITY</span>
      </div>
      <div style="display:flex;gap:7px;flex-shrink:0">
        <button class="btn-cta-primary" style="font-size:11.5px;padding:7px 14px;background:var(--green);box-shadow:none" onclick="doApprove(event,${a.id},true)">✓ Setuju</button>
        <button class="btn-cta-secondary" style="font-size:11.5px;padding:6px 12px;border-color:var(--red);color:var(--red)" onclick="doReject(event,${a.id},true)">✕ Tolak</button>
      </div>
    </div>`).join('') + '</div>';
    }

    // ═══════════════════════════════════════════════
    //  RENDER: PROJECT DRILLDOWN
    // ═══════════════════════════════════════════════
    function openProjDrilldown(id) {
      const p = SRC.projects.find(pr => pr.id === id); if (!p) return;
      document.getElementById('ddProjTitle').textContent = p.name;
      const over = p.real > p.kontrak;
      const serapan = Math.round(p.real / p.kontrak * 100);
      const rab = SRC.rab[id];
      const termin = SRC.termin.find(t => t.projId === id);

      document.getElementById('dd-project-body').innerHTML = `
    <div class="proj-stat-grid">
      <div class="proj-stat-card">
        <div class="proj-stat-lbl">Nilai Kontrak</div>
        <div class="proj-stat-val">${fmt(p.kontrak)}</div>
        <div class="proj-stat-sub">${p.client}</div>
      </div>
      <div class="proj-stat-card" style="${over ? 'border-color:var(--red-border)' : 'border-color:var(--green-border)'}">
        <div class="proj-stat-lbl">Realisasi Biaya</div>
        <div class="proj-stat-val" style="color:${over ? 'var(--red)' : 'var(--tx)'}">${fmt(p.real)}</div>
        <div class="proj-stat-sub" style="color:${over ? 'var(--red)' : 'var(--green)'}">${over ? '⚠ Over Budget' : '✓ Under Budget'}</div>
      </div>
      <div class="proj-stat-card">
        <div class="proj-stat-lbl">Progress Fisik</div>
        <div class="proj-stat-val">${p.prog}%</div>
        <div class="prog-bar" style="margin-top:8px"><div class="prog-fill" style="width:${p.prog}%;background:${over ? 'var(--red)' : 'var(--blue)'}"></div></div>
      </div>
      <div class="proj-stat-card">
        <div class="proj-stat-lbl">Serapan Anggaran</div>
        <div class="proj-stat-val">${serapan}%</div>
        <div class="proj-stat-sub">Deviasi: ${p.prog - serapan > 0 ? '+' : ''}${p.prog - serapan}%</div>
      </div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px">
      ${[['PM', p.pm], ['Tipe', p.tipe], ['Lokasi', p.lokasi], ['Durasi', p.durasi + ' hari'], ['Mulai', p.mulai], ['Selesai', p.selesai]].map(([k, v]) => `
        <div style="background:var(--bg3);border:1px solid var(--border);border-radius:var(--r-sm);padding:8px 12px">
          <div style="font-size:9px;text-transform:uppercase;letter-spacing:.1em;color:var(--tx3);font-weight:700;margin-bottom:2px">${k}</div>
          <div style="font-size:12.5px;font-weight:600;color:var(--tx)">${v}</div>
        </div>`).join('')}
    </div>
    <div class="tab-bar">
      <button class="tab active" onclick="ddTab('rab',this)">BOQ / RAB</button>
      <button class="tab" onclick="ddTab('termin',this)">Termin</button>
      <button class="tab" onclick="ddTab('notes',this)">Catatan & Aksi</button>
    </div>
    <div class="tab-panel active" id="ddtab-rab">
      ${rab ? `<div style="overflow-x:auto"><table style="min-width:600px">
        <thead><tr><th style="width:40px;text-align:center">No.</th><th>Uraian Pekerjaan</th><th style="text-align:right">Vol.</th><th>Sat.</th><th style="text-align:right">Harga Sat.</th><th style="text-align:right">Sub Total</th><th style="text-align:right">Realisasi</th><th style="text-align:right">Status</th></tr></thead>
        <tbody>${rab.map(div => {
        let h = `<tr style="background:var(--bg3)"><td colspan="8" style="padding:9px 14px;font-family:var(--ff-head);font-weight:700;font-size:12px;color:var(--tx)">${div.divisi}</td></tr>`;
        div.items.forEach(item => {
          const st = item.vol * item.hsat; const over = item.real > st && st > 0; const noReal = item.real === 0;
          h += `<tr class="boq-item-row"><td class="boq-no">${item.no}</td><td class="boq-uraian">${item.uraian}${item.sub ? `<small>${item.sub}</small>` : ''}</td><td class="boq-num" style="text-align:right">${item.vol.toLocaleString('id-ID')}</td><td style="font-size:12px;color:var(--tx3)">${item.sat}</td><td class="boq-num" style="text-align:right;color:var(--tx2)">${fmtRp(item.hsat)}</td><td class="boq-num" style="text-align:right">${fmtRp(st)}</td><td class="boq-num ${over ? 'over-text' : noReal ? '' : 'ok-text'}" style="text-align:right">${noReal ? `<span style="color:var(--tx4);font-size:10px;font-style:italic">Belum</span>` : fmtRp(item.real)}</td><td style="text-align:right"><span class="deviation-badge ${over ? 'dev-over' : noReal ? 'dev-warn' : 'dev-ok'}" style="font-size:10px">${over ? 'Over' : noReal ? '—' : 'OK'}</span></td></tr>`;
        }); return h;
      }).join('')}
        </tbody>
      </table></div>`: `<div class="empty-state"><div class="empty-icon">📄</div><div class="empty-title">Data BOQ belum tersedia</div><div class="empty-desc">Silakan input BOQ untuk proyek ini</div>${ST.currentRole === 'admin' ? `<button class="empty-btn" onclick="openModal('tambahItem');closeDrilldown('project')">Tambah Item BOQ</button>` : `<p style="font-size:12px;color:var(--tx3);margin-top:6px">Hubungi Admin untuk menambahkan item BOQ.</p>`}</div>`}
    </div>
    <div class="tab-panel" id="ddtab-termin">
      ${termin ? termin.items.map(item => {
        const val = p.kontrak * item.pct / 100;
        const isPaid = item.status === 'paid', isPend = item.status === 'pending';
        return `<div class="termin-row">
          <div class="termin-no ${isPaid ? 'paid' : isPend ? 'current' : ''}">${item.no}</div>
          <div class="termin-body"><div class="termin-name">${item.nama} (${item.pct}%)</div><div class="termin-cond">${item.syarat}${item.tgl ? ` · ${item.tgl}` : ''}</div></div>
          <div style="text-align:right"><div class="termin-val" style="color:${isPaid ? 'var(--green)' : isPend ? 'var(--amber)' : 'var(--tx3)'}">${fmt(val)}</div>
          <span class="termin-status-pill ${isPaid ? 'ts-paid' : isPend ? 'ts-pending' : 'ts-locked'}">${isPaid ? '✓ Lunas' : isPend ? '⏳ Siap' : '🔒 Terkunci'}</span>
          ${isPend ? `<div style="margin-top:6px"><button class="btn-cta-primary" style="font-size:10.5px;padding:5px 10px" onclick="toast('Mengajukan termin...','amber')">Ajukan</button></div>` : ''}</div>
        </div>`;
      }).join('') : `<div class="empty-state"><div class="empty-icon">📋</div><div class="empty-title">Data termin belum tersedia</div></div>`}
    </div>
    <div class="tab-panel" id="ddtab-notes">
      <div style="background:var(--bg3);border:1px solid var(--border);border-radius:var(--r-md);padding:16px;font-size:13px;color:var(--tx2);line-height:1.6;margin-bottom:14px">
        <div style="margin-bottom:8px;font-family:var(--ff-head);font-weight:700;color:var(--tx);font-size:14px">Catatan Terakhir</div>
        ${over ? `<div style="color:var(--red);margin-bottom:8px;padding:8px 12px;background:var(--red-soft);border-radius:var(--r-sm);border:1px solid var(--red-border)">⚠ Proyek ini <strong>over budget</strong> — segera lakukan audit material dan evaluasi scope pekerjaan.</div>` : ''}
        <div>Status lapangan: Pekerjaan sedang berjalan. Laporan progress terakhir ${p.prog}% dari target. PM: ${p.pm}</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap">
${ST.currentRole === 'admin' ? `<button class="btn-cta-primary" onclick="openModal('tambahItem');closeDrilldown('project')">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
          Edit BOQ
        </button>` : ''}
        <button class="btn-cta-secondary" onclick="simulateExport('Laporan ${p.name}')">Export Laporan</button>
        <button class="btn-cta-secondary" onclick="showPage('boq',document.getElementById('nav-boq'));selectBOQProj(${p.id});closeDrilldown('project')">Lihat BOQ Penuh</button>
      </div>
    </div>`;

      openDrilldown('project');
    }

    function ddTab(name, btn) {
      document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
      document.querySelectorAll('.tab-bar .tab').forEach(t => t.classList.remove('active'));
      document.getElementById('ddtab-' + name)?.classList.add('active');
      if (btn) btn.classList.add('active');
    }

    // ═══════════════════════════════════════════════
    //  KPI MODAL
    // ═══════════════════════════════════════════════
    function openKpiModal(type) {
      const info = {
        overbudget: { title: 'Proyek Over Budget', items: ['Jl. Hashmicro Office — Kontrak Rp 8,9M → Realisasi Rp 9,4M · Deviasi +Rp 0,5M', 'Nehemia Wall — 12% progress namun biaya sudah Rp 0,8M dari kontrak Rp 19,2M', 'Rekomendasi: Audit material & labor cost, review BOQ spesifik divisi pekerjaan khusus'] },
        delay: { title: 'Proyek Risiko Keterlambatan', items: ['Gedung TGK Unilever — 55% fisik padahal 60% durasi terpakai (lagging 5%)', 'Villa Sentul Premium — 45% fisik di 50% durasi, ritme lambat', 'Gudang Logistik BSD — On Hold 2 minggu, perlu keputusan resume/terminasi', 'Rekomendasi: Tambah sumber daya lapangan, review jadwal mingguan'] },
        ontrack: { title: 'Proyek On Track', items: ['Interior Restaurant — 92% fisik, sisa budget Rp 2,6M, estimasi selesai tepat waktu', 'Kantor PT Blank — Selesai 100%, hemat Rp 2,8M dari nilai kontrak', 'Expansion Factory II — 78% fisik, anggaran aman, di jalur tepat waktu'] },
      };
      const d = info[type]; if (!d) return;
      document.getElementById('kpiModalTitle').textContent = d.title;
      document.getElementById('kpiModalBody').innerHTML = `<div style="display:flex;flex-direction:column;gap:8px">
    ${d.items.map(it => `<div style="display:flex;gap:10px;padding:11px 14px;background:var(--bg3);border-radius:var(--r-sm);font-size:12.5px;color:var(--tx2);border:1px solid var(--border)">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="var(--brand)" stroke-width="2.5" style="flex-shrink:0;margin-top:2px"><polyline points="9 18 15 12 9 6"/></svg>
      ${it}</div>`).join('')}
  </div>`;
      document.getElementById('kpiModal').classList.add('show');
    }
