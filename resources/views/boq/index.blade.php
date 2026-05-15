@extends('layouts.app')
@section('title', 'BOQ — ' . $project->nama_proyek)

@section('content')
<div class="page active" id="page-boq-laravel">

    {{-- Breadcrumb --}}
    <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--tx3);margin-bottom:12px">
        <a href="{{ route('projects.index') }}" style="color:var(--tx3);text-decoration:none">Proyek</a>
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="9 18 15 12 9 6"/>
        </svg>
        <a href="{{ route('projects.show', $project) }}" style="color:var(--tx3);text-decoration:none">
            {{ $project->nama_proyek }}
        </a>
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="9 18 15 12 9 6"/>
        </svg>
        <span style="color:var(--tx)">BOQ / RAB</span>
    </div>

    {{-- Page Header --}}
    <div class="page-hd">
        <div class="page-hd-left">
            <div class="page-title">BOQ — {{ $project->nama_proyek }}</div>
            <div class="page-desc">
                {{ $project->kode_proyek }} · {{ $project->client }}
                @if($project->lokasi) · {{ $project->lokasi }} @endif
            </div>
        </div>
        <div class="page-hd-cta">
            @can('update', $project)
            <button class="btn-cta-secondary" onclick="BOQ.addDivision()" id="btnAddDiv">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Tambah Divisi
            </button>
            @endcan
        </div>
    </div>

    {{-- Summary Strip --}}
    <div class="boq-summary-strip" id="boqSummaryStrip" style="display:flex">
        <div class="boq-sum-item">
            <div class="boq-sum-label">Total RAB</div>
            <div class="boq-sum-val" id="sumTotalRab">Rp {{ number_format($summary['totalRab'], 0, ',', '.') }}</div>
        </div>
        <div class="boq-sum-item">
            <div class="boq-sum-label">Realisasi</div>
            <div class="boq-sum-val {{ $summary['totalRealisasi'] > $summary['totalRab'] ? 'over' : 'ok' }}"
                 id="sumTotalReal">
                Rp {{ number_format($summary['totalRealisasi'], 0, ',', '.') }}
            </div>
        </div>
        <div class="boq-sum-item">
            <div class="boq-sum-label">Deviasi</div>
            <div class="boq-sum-val {{ $summary['deviasi'] < 0 ? 'over' : 'ok' }}" id="sumDeviasi">
                {{ $summary['deviasi'] >= 0 ? '+' : '−' }}Rp {{ number_format(abs($summary['deviasi']), 0, ',', '.') }}
            </div>
        </div>
        <div class="boq-sum-item">
            <div class="boq-sum-label">Serapan</div>
            <div class="boq-sum-val" id="sumSerapan">{{ $summary['serapan'] }}%</div>
        </div>
        <div class="boq-sum-item">
            <div class="boq-sum-label">Divisi</div>
            <div class="boq-sum-val" id="sumDivisi">{{ $summary['divisiCount'] }}</div>
        </div>
        <div class="boq-sum-item">
            <div class="boq-sum-label">Item</div>
            <div class="boq-sum-val" id="sumItem">{{ $summary['itemCount'] }}</div>
        </div>
        <div style="margin-left:auto;display:flex;align-items:center">
            <span id="sumStatusBadge"
                class="{{ $summary['deviasi'] < 0 ? 'deviation-badge dev-over' : 'deviation-badge dev-ok' }}">
                {{ $summary['deviasi'] < 0 ? '⚠ Over Budget' : '✓ Under Budget' }}
            </span>
        </div>
    </div>

    {{-- BOQ Content --}}
    <div id="boqContent">
        @forelse($divisions as $div)
        <x-boq-division :division="$div" :project="$project" />
        @empty
        <div class="table-card">
            <div class="empty-state" style="padding:48px 0">
                <div class="empty-icon">📋</div>
                <div class="empty-title">BOQ belum tersedia</div>
                <div class="empty-desc">Tambahkan divisi pekerjaan untuk memulai BOQ proyek ini</div>
                @can('update', $project)
                <button class="empty-btn" onclick="BOQ.addDivision()">+ Tambah Divisi Pertama</button>
                @endcan
            </div>
        </div>
        @endforelse
    </div>

</div>

{{-- Modal: Tambah/Edit Divisi --}}
<div class="modal-overlay" id="modal-addDiv" role="dialog" aria-modal="true">
    <div class="modal" style="max-width:440px">
        <div class="modal-hd">
            <div class="modal-title" id="addDivTitle">Tambah Divisi</div>
            <button class="modal-close" onclick="closeModalById('modal-addDiv')">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="editDivId">
            <div class="form-group">
                <label class="form-label">Nama Divisi <span style="color:var(--red)">*</span></label>
                <input class="form-input" type="text" id="divNama"
                    placeholder="cth. A. Pekerjaan Persiapan">
            </div>
        </div>
        <div class="modal-footer" style="display:flex;justify-content:flex-end;gap:8px;padding:14px 20px;border-top:1px solid var(--border)">
            <button class="btn btn-ghost" onclick="closeModalById('modal-addDiv')">Batal</button>
            <button class="btn btn-primary" onclick="BOQ.saveDivision()">Simpan Divisi</button>
        </div>
    </div>
</div>

{{-- Modal: Tambah/Edit Item --}}
<div class="modal-overlay" id="modal-addItem" role="dialog" aria-modal="true">
    <div class="modal" style="max-width:560px">
        <div class="modal-hd">
            <div class="modal-title" id="addItemTitle">Tambah Item</div>
            <button class="modal-close" onclick="closeModalById('modal-addItem')">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="editItemId">
            <input type="hidden" id="editItemDivId">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kode Item</label>
                    <input class="form-input" type="text" id="itemKode" placeholder="cth. A.1">
                </div>
                <div class="form-group" style="grid-column:1/-1">
                    <label class="form-label">Nama Item <span style="color:var(--red)">*</span></label>
                    <input class="form-input" type="text" id="itemNama"
                        placeholder="cth. Mobilisasi & demobilisasi alat">
                </div>
                <div class="form-group">
                    <label class="form-label">Volume <span style="color:var(--red)">*</span></label>
                    <input class="form-input" type="number" id="itemVol" min="0" step="0.01"
                        oninput="BOQ.calcPreview()">
                </div>
                <div class="form-group">
                    <label class="form-label">Satuan <span style="color:var(--red)">*</span></label>
                    <select class="form-select" id="itemSat">
                        @foreach(App\Models\BoqItem::satuanOptions() as $sat)
                        <option value="{{ $sat }}">{{ $sat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="grid-column:1/-1">
                    <label class="form-label">Harga Satuan (Rp) <span style="color:var(--red)">*</span></label>
                    <input class="form-input" type="text" id="itemHsat"
                        placeholder="cth. 85.000.000"
                        oninput="formatRupiahInput(this);BOQ.calcPreview()">
                </div>
                <div class="form-group" style="grid-column:1/-1">
                    <div id="itemSubtotalPreview"
                        style="display:none;padding:10px 14px;background:var(--brand3);border:1px solid rgba(124,86,48,.2);border-radius:8px;font-size:13px;font-weight:600;color:var(--brand)">
                    </div>
                </div>
                <div class="form-group" style="grid-column:1/-1">
                    <label class="form-label">Realisasi (Rp)</label>
                    <input class="form-input" type="text" id="itemReal"
                        placeholder="0"
                        oninput="formatRupiahInput(this)">
                </div>
                <div class="form-group" style="grid-column:1/-1">
                    <label class="form-label">Keterangan</label>
                    <input class="form-input" type="text" id="itemKet"
                        placeholder="Spesifikasi singkat...">
                </div>
            </div>
        </div>
        <div class="modal-footer" style="display:flex;justify-content:flex-end;gap:8px;padding:14px 20px;border-top:1px solid var(--border)">
            <button class="btn btn-ghost" onclick="closeModalById('modal-addItem')">Batal</button>
            <button class="btn btn-primary" onclick="BOQ.saveItem()" id="btnSaveItem">Simpan Item</button>
        </div>
    </div>
</div>

@push('styles')
<style>
.modal-footer { display:flex;justify-content:flex-end;gap:8px;padding:14px 20px;border-top:1px solid var(--border); }
.deviation-badge { font-size:11px;font-weight:700;padding:3px 9px;border-radius:5px; }
.dev-over { background:rgba(192,57,43,.1);color:var(--red); }
.dev-ok   { background:rgba(46,125,82,.1);color:var(--green); }
.boq-action-btn {
    padding:3px 7px;border-radius:5px;font-size:11px;font-weight:600;
    border:1px solid var(--border);background:var(--bg2);color:var(--tx3);
    cursor:pointer;transition:all .15s;
}
.boq-action-btn:hover { border-color:var(--brand);color:var(--brand);background:var(--brand3); }
.boq-action-btn.del:hover { border-color:var(--red);color:var(--red);background:rgba(192,57,43,.06); }
</style>
@endpush

@push('scripts')
<script>
// ══════════════════════════════════════════════════════
// BOQ Module — Realtime CRUD dengan Laravel API
// ══════════════════════════════════════════════════════
const BOQ = (function () {
  'use strict';

  const CSRF       = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
  const PROJECT_ID = {{ $project->id }};
  const CAN_EDIT   = {{ auth()->user()->can('update', $project) ? 'true' : 'false' }};

  // ── HTTP helpers ────────────────────────────────────
  async function api(method, url, data) {
    const opts = {
      method,
      headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept':'application/json' },
    };
    if (data) opts.body = JSON.stringify(data);
    const res = await fetch(url, opts);
    if (!res.ok) {
      const err = await res.json().catch(() => ({ message: 'Terjadi kesalahan server' }));
      throw new Error(err.message || 'Error ' + res.status);
    }
    return res.json();
  }

  // ── Rupiah Helpers ──────────────────────────────────
  function toRaw(val) {
    return parseFloat(String(val).replace(/\./g,'').replace(',','.')) || 0;
  }
  function fmtRp(val) {
    return 'Rp ' + Number(val).toLocaleString('id-ID');
  }

  // ── Update Summary Strip ─────────────────────────────
  async function refreshSummary() {
    try {
      const res = await api('GET', `/projects/${PROJECT_ID}/boq/summary`);
      document.getElementById('sumTotalRab').textContent  = fmtRp(res.totalRab);
      document.getElementById('sumTotalReal').textContent = fmtRp(res.totalRealisasi);
      document.getElementById('sumSerapan').textContent   = res.serapan + '%';
      document.getElementById('sumDivisi').textContent    = res.divisiCount;
      document.getElementById('sumItem').textContent      = res.itemCount;

      const devEl = document.getElementById('sumDeviasi');
      const over  = res.deviasi < 0;
      devEl.textContent = (over ? '−' : '+') + fmtRp(Math.abs(res.deviasi));
      devEl.className   = 'boq-sum-val ' + (over ? 'over' : 'ok');

      const badge = document.getElementById('sumStatusBadge');
      badge.className   = 'deviation-badge ' + (over ? 'dev-over' : 'dev-ok');
      badge.textContent = over ? '⚠ Over Budget' : '✓ Under Budget';
    } catch(e) {
      console.warn('[BOQ] refreshSummary failed:', e);
    }
  }

  // ── DIVISION ─────────────────────────────────────────
  function addDivision() {
    if (!CAN_EDIT) return;
    document.getElementById('addDivTitle').textContent = 'Tambah Divisi';
    document.getElementById('editDivId').value = '';
    document.getElementById('divNama').value   = '';
    openModal('addDiv');
  }

  function editDivision(id, nama) {
    if (!CAN_EDIT) return;
    document.getElementById('addDivTitle').textContent = 'Edit Divisi';
    document.getElementById('editDivId').value = id;
    document.getElementById('divNama').value   = nama;
    openModal('addDiv');
  }

  async function saveDivision() {
    const id   = document.getElementById('editDivId').value;
    const nama = document.getElementById('divNama').value.trim();
    if (!nama) { if(typeof toast==='function') toast('Nama divisi wajib diisi','red'); return; }

    try {
      if (id) {
        await api('PUT', `/boq/divisions/${id}`, { project_id: PROJECT_ID, nama_divisi: nama });
        document.querySelector(`[data-div-id="${id}"] .boq-divisi`).textContent = nama;
        if(typeof toast==='function') toast('Divisi diperbarui','green');
      } else {
        const res = await api('POST', `/projects/${PROJECT_ID}/boq/divisions`, {
          project_id: PROJECT_ID, nama_divisi: nama
        });
        appendDivisionBlock(res.division);
        await refreshSummary();
        if(typeof toast==='function') toast('Divisi berhasil ditambahkan','green');
      }
      closeModalById('modal-addDiv');
    } catch(e) {
      if(typeof toast==='function') toast(e.message,'red');
    }
  }

  async function deleteDivision(id, nama) {
    if (!CAN_EDIT) return;
    if (!confirm(`Hapus divisi "${nama}" dan semua itemnya?`)) return;
    try {
      await api('DELETE', `/boq/divisions/${id}`);
      document.querySelector(`[data-div-id="${id}"]`)?.remove();
      await refreshSummary();
      if(typeof toast==='function') toast('Divisi dihapus','green');
    } catch(e) {
      if(typeof toast==='function') toast(e.message,'red');
    }
  }

  function appendDivisionBlock(div) {
    const container = document.getElementById('boqContent');
    const html = buildDivisionHTML(div, []);
    const wrapper = document.createElement('div');
    wrapper.innerHTML = html;
    // Hapus empty state jika ada
    const emptyState = container.querySelector('.table-card');
    if (emptyState && emptyState.querySelector('.empty-state')) emptyState.remove();
    container.appendChild(wrapper.firstElementChild);
  }

  function buildDivisionHTML(div, items) {
    return `
    <div class="table-card" style="margin-bottom:14px" data-div-id="${div.id}">
      <div class="boq-section-hd" style="display:flex;align-items:center;gap:8px;padding:10px 14px;background:var(--bg2);border-bottom:1px solid var(--border)">
        <svg class="boq-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="transform:rotate(90deg);transition:transform .2s;cursor:pointer" onclick="toggleDiv(this)">
          <polyline points="9 18 15 12 9 6"/>
        </svg>
        <span class="boq-divisi" style="flex:1;font-weight:700">${div.nama_divisi}</span>
        ${CAN_EDIT ? `
        <button class="boq-action-btn" onclick="BOQ.editDivision(${div.id},'${div.nama_divisi.replace(/'/g,"\\'")}')">Edit</button>
        <button class="boq-action-btn" onclick="BOQ.addItem(${div.id})">+ Item</button>
        <button class="boq-action-btn del" onclick="BOQ.deleteDivision(${div.id},'${div.nama_divisi.replace(/'/g,"\\'")}')">Hapus</button>
        ` : ''}
      </div>
      <div class="boq-div-body" style="overflow-x:auto">
        <table style="min-width:700px">
          <thead><tr>
            <th style="width:50px;text-align:center">No</th>
            <th>Uraian</th>
            <th style="text-align:right;width:80px">Vol</th>
            <th style="width:55px">Sat</th>
            <th style="text-align:right;width:130px">Harga Satuan</th>
            <th style="text-align:right;width:130px">Sub Total</th>
            <th style="text-align:right;width:120px">Realisasi</th>
            ${CAN_EDIT ? '<th style="width:70px;text-align:center">Aksi</th>' : ''}
          </tr></thead>
          <tbody id="divBody-${div.id}">
            ${items.map(i => buildItemRow(i)).join('')}
          </tbody>
        </table>
      </div>
    </div>`;
  }

  function buildItemRow(item) {
    const over = item.realisasi > item.subtotal && item.subtotal > 0;
    return `<tr data-item-id="${item.id}">
      <td style="text-align:center;font-family:var(--ff-mono);font-size:11px;color:var(--tx3)">${item.kode_item||''}</td>
      <td>
        <div style="font-weight:500">${item.nama_item}</div>
        ${item.keterangan ? `<div style="font-size:10.5px;color:var(--tx3)">${item.keterangan}</div>` : ''}
      </td>
      <td style="text-align:right;font-family:var(--ff-mono);font-size:12px">${parseFloat(item.volume).toLocaleString('id-ID')}</td>
      <td style="font-size:12px;color:var(--tx3)">${item.satuan}</td>
      <td style="text-align:right;font-family:var(--ff-mono);font-size:12px">${fmtRp(item.harga_satuan)}</td>
      <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;font-weight:600">${fmtRp(item.subtotal)}</td>
      <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;color:${over?'var(--red)':'var(--tx)'}">${fmtRp(item.realisasi)}</td>
      ${CAN_EDIT ? `<td style="text-align:center">
        <div style="display:flex;gap:3px;justify-content:center">
          <button class="boq-action-btn" onclick="BOQ.editItem(${JSON.stringify(item).replace(/"/g,'&quot;')})">Edit</button>
          <button class="boq-action-btn del" onclick="BOQ.deleteItem(${item.id})">✕</button>
        </div>
      </td>` : ''}
    </tr>`;
  }

  // ── ITEM ────────────────────────────────────────────
  function addItem(divId) {
    if (!CAN_EDIT) return;
    document.getElementById('addItemTitle').textContent  = 'Tambah Item';
    document.getElementById('editItemId').value   = '';
    document.getElementById('editItemDivId').value= divId;
    ['itemKode','itemNama','itemVol','itemHsat','itemReal','itemKet'].forEach(id => {
      const el = document.getElementById(id);
      if(el) el.value = '';
    });
    document.getElementById('itemSat').value = 'm²';
    document.getElementById('itemSubtotalPreview').style.display = 'none';
    openModal('addItem');
  }

  function editItem(item) {
    if (!CAN_EDIT) return;
    document.getElementById('addItemTitle').textContent  = 'Edit Item';
    document.getElementById('editItemId').value   = item.id;
    document.getElementById('editItemDivId').value= item.division_id;
    document.getElementById('itemKode').value     = item.kode_item || '';
    document.getElementById('itemNama').value     = item.nama_item;
    document.getElementById('itemVol').value      = item.volume;
    document.getElementById('itemSat').value      = item.satuan;
    document.getElementById('itemHsat').value     = Number(item.harga_satuan).toLocaleString('id-ID');
    document.getElementById('itemReal').value     = Number(item.realisasi).toLocaleString('id-ID');
    document.getElementById('itemKet').value      = item.keterangan || '';
    calcPreview();
    openModal('addItem');
  }

  async function saveItem() {
    const id    = document.getElementById('editItemId').value;
    const divId = document.getElementById('editItemDivId').value;
    const nama  = document.getElementById('itemNama').value.trim();
    const vol   = parseFloat(document.getElementById('itemVol').value) || 0;
    const sat   = document.getElementById('itemSat').value;
    const hsat  = toRaw(document.getElementById('itemHsat').value);

    if (!nama)     { if(typeof toast==='function') toast('Nama item wajib diisi','red'); return; }
    if (vol <= 0)  { if(typeof toast==='function') toast('Volume harus lebih dari 0','red'); return; }
    if (hsat <= 0) { if(typeof toast==='function') toast('Harga satuan harus lebih dari 0','red'); return; }

    const payload = {
      division_id:  parseInt(divId),
      kode_item:    document.getElementById('itemKode').value.trim(),
      nama_item:    nama,
      volume:       vol,
      satuan:       sat,
      harga_satuan: hsat,
      realisasi:    toRaw(document.getElementById('itemReal').value),
      keterangan:   document.getElementById('itemKet').value.trim(),
    };

    document.getElementById('btnSaveItem').disabled = true;
    try {
      let res;
      if (id) {
        res = await api('PUT', `/boq/items/${id}`, payload);
        const row = document.querySelector(`[data-item-id="${id}"]`);
        if (row) row.outerHTML = buildItemRow(res.item);
      } else {
        res = await api('POST', `/boq/divisions/${divId}/items`, payload);
        const tbody = document.getElementById(`divBody-${divId}`);
        if (tbody) tbody.insertAdjacentHTML('beforeend', buildItemRow(res.item));
      }
      await refreshSummary();
      closeModalById('modal-addItem');
      if(typeof toast==='function') toast('Item berhasil disimpan','green');
    } catch(e) {
      if(typeof toast==='function') toast(e.message,'red');
    } finally {
      document.getElementById('btnSaveItem').disabled = false;
    }
  }

  async function deleteItem(id) {
    if (!confirm('Hapus item ini?')) return;
    try {
      await api('DELETE', `/boq/items/${id}`);
      document.querySelector(`[data-item-id="${id}"]`)?.remove();
      await refreshSummary();
      if(typeof toast==='function') toast('Item dihapus','green');
    } catch(e) {
      if(typeof toast==='function') toast(e.message,'red');
    }
  }

  // ── Subtotal Preview ─────────────────────────────────
  function calcPreview() {
    const vol  = parseFloat(document.getElementById('itemVol')?.value) || 0;
    const hsat = toRaw(document.getElementById('itemHsat')?.value);
    const prev = document.getElementById('itemSubtotalPreview');
    if (!prev) return;
    if (vol > 0 && hsat > 0) {
      const sub = vol * hsat;
      prev.style.display = 'block';
      prev.textContent   = '= ' + fmtRp(sub);
    } else {
      prev.style.display = 'none';
    }
  }

  // ── Toggle div collapse ──────────────────────────────
  function toggleDiv(arrowEl) {
    const card  = arrowEl.closest('.table-card');
    const body  = card?.querySelector('.boq-div-body');
    if (!body) return;
    const open  = body.style.display !== 'none';
    body.style.display  = open ? 'none' : '';
    arrowEl.style.transform = open ? 'rotate(0deg)' : 'rotate(90deg)';
  }

  return { addDivision, editDivision, saveDivision, deleteDivision,
           addItem, editItem, saveItem, deleteItem, calcPreview };
}());

// ── Rupiah formatter global ───────────────────────────
function formatRupiahInput(el) {
  const raw = parseFloat(String(el.value).replace(/\./g,'').replace(',','.')) || 0;
  el.value  = raw ? raw.toLocaleString('id-ID') : '';
}

// ── Toggle collapse dari Blade (existing code pattern) ───
function toggleDiv(arrowEl) { BOQ_toggleDiv(arrowEl); }
</script>
@endpush
@endsection
