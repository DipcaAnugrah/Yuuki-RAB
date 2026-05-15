@extends('layouts.app')
@section('title', 'Tambah Proyek Baru')

@section('content')
<div class="page active" id="page-create-project">

    {{-- Breadcrumb --}}
    <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--tx3);margin-bottom:16px">
        <a href="{{ route('projects.index') }}" style="color:var(--tx3);text-decoration:none">Proyek</a>
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="9 18 15 12 9 6"/>
        </svg>
        <span style="color:var(--tx)">Tambah Proyek Baru</span>
    </div>

    <div style="max-width:680px;margin:0 auto">

        {{-- Wizard Progress Bar --}}
        <div class="wizard-progress" id="wizardProgress">
            @php
            $steps = [
                ['num'=>1,'label'=>'Informasi','icon'=>'M9 12h6M9 16h6M9 8h6M5 3h14a2 2 0 012 2v16a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z'],
                ['num'=>2,'label'=>'Klien','icon'=>'M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2M12 11a4 4 0 100-8 4 4 0 000 8z'],
                ['num'=>3,'label'=>'Kontrak','icon'=>'M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6'],
                ['num'=>4,'label'=>'Jadwal','icon'=>'M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01'],
                ['num'=>5,'label'=>'Konfirmasi','icon'=>'M20 6L9 17l-5-5'],
            ];
            @endphp
            @foreach($steps as $step)
            <div class="wizard-step" id="wStep{{ $step['num'] }}" data-step="{{ $step['num'] }}">
                <div class="wizard-step-circle">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="{{ $step['icon'] }}"/>
                    </svg>
                </div>
                <div class="wizard-step-label">{{ $step['label'] }}</div>
            </div>
            @if(!$loop->last)
            <div class="wizard-step-line" id="wLine{{ $step['num'] }}"></div>
            @endif
            @endforeach
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('projects.store') }}" id="projectForm" novalidate>
            @csrf

            {{-- ═══ STEP 1: Informasi Proyek ═══ --}}
            <div class="wizard-panel active" id="wPanel1">
                <div class="table-card" style="margin-bottom:0">
                    <div style="padding:20px 22px;border-bottom:1px solid var(--border)">
                        <div style="font-family:var(--ff-head);font-size:15px;font-weight:700;color:var(--tx)">
                            Informasi Proyek
                        </div>
                        <div style="font-size:12px;color:var(--tx3);margin-top:3px">
                            Data dasar identifikasi proyek
                        </div>
                    </div>
                    <div style="padding:20px 22px">
                        <div class="form-row">
                            <div class="form-group" style="grid-column:1/-1">
                                <label class="form-label">
                                    Nama Proyek <span style="color:var(--red)">*</span>
                                </label>
                                <input class="form-input @error('nama_proyek') is-invalid @enderror"
                                    type="text" name="nama_proyek"
                                    value="{{ old('nama_proyek') }}"
                                    placeholder="cth. Gedung Kantor PT XYZ Lantai 5"
                                    id="f_nama_proyek">
                                @error('nama_proyek')
                                <div class="field-error-msg">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Tipe Pekerjaan</label>
                                <select class="form-select" name="tipe_pekerjaan" id="f_tipe">
                                    <option value="">— Pilih Tipe —</option>
                                    @foreach($tipeOptions as $tipe)
                                    <option value="{{ $tipe }}" @selected(old('tipe_pekerjaan') === $tipe)>
                                        {{ $tipe }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Project Manager</label>
                                <input class="form-input" type="text" name="project_manager"
                                    value="{{ old('project_manager') }}"
                                    placeholder="Nama PM"
                                    id="f_pm">
                            </div>

                            <div class="form-group" style="grid-column:1/-1">
                                <label class="form-label">Keterangan / Scope Singkat</label>
                                <textarea class="form-input" name="keterangan" rows="3"
                                    placeholder="Deskripsi singkat lingkup pekerjaan..."
                                    style="resize:vertical;line-height:1.5"
                                    id="f_keterangan">{{ old('keterangan') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══ STEP 2: Data Klien ═══ --}}
            <div class="wizard-panel" id="wPanel2">
                <div class="table-card" style="margin-bottom:0">
                    <div style="padding:20px 22px;border-bottom:1px solid var(--border)">
                        <div style="font-family:var(--ff-head);font-size:15px;font-weight:700;color:var(--tx)">Data Klien</div>
                        <div style="font-size:12px;color:var(--tx3);margin-top:3px">Informasi klien / pemilik proyek</div>
                    </div>
                    <div style="padding:20px 22px">
                        <div class="form-row">
                            <div class="form-group" style="grid-column:1/-1">
                                <label class="form-label">
                                    Nama Klien / Owner <span style="color:var(--red)">*</span>
                                </label>
                                <input class="form-input @error('client') is-invalid @enderror"
                                    type="text" name="client"
                                    value="{{ old('client') }}"
                                    placeholder="PT Nama Perusahaan"
                                    id="f_client">
                                @error('client')
                                <div class="field-error-msg">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group" style="grid-column:1/-1">
                                <label class="form-label">Lokasi Proyek</label>
                                <input class="form-input" type="text" name="lokasi"
                                    value="{{ old('lokasi') }}"
                                    placeholder="cth. Kawasan Industri, Karawang"
                                    id="f_lokasi">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══ STEP 3: Nilai Kontrak ═══ --}}
            <div class="wizard-panel" id="wPanel3">
                <div class="table-card" style="margin-bottom:0">
                    <div style="padding:20px 22px;border-bottom:1px solid var(--border)">
                        <div style="font-family:var(--ff-head);font-size:15px;font-weight:700;color:var(--tx)">Nilai Kontrak</div>
                        <div style="font-size:12px;color:var(--tx3);margin-top:3px">Informasi finansial proyek</div>
                    </div>
                    <div style="padding:20px 22px">
                        <div class="form-row">
                            <div class="form-group" style="grid-column:1/-1">
                                <label class="form-label">
                                    Nilai Kontrak (Rp) <span style="color:var(--red)">*</span>
                                </label>
                                <input class="form-input @error('nilai_kontrak') is-invalid @enderror"
                                    type="text" name="nilai_kontrak"
                                    value="{{ old('nilai_kontrak') }}"
                                    placeholder="cth. 12.500.000.000"
                                    id="f_kontrak"
                                    oninput="formatRupiah(this)">
                                @error('nilai_kontrak')
                                <div class="field-error-msg">{{ $message }}</div>
                                @enderror
                                <div style="font-size:11px;color:var(--tx4);margin-top:5px" id="kontrakPreview"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Retensi (%)</label>
                                <input class="form-input" type="number" name="retensi_pct"
                                    value="{{ old('retensi_pct', 5) }}"
                                    min="0" max="100" id="f_retensi">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Status Awal</label>
                                <select class="form-select" name="status" id="f_status">
                                    @foreach($statusOptions as $val => $label)
                                    <option value="{{ $val }}" @selected(old('status','draft') === $val)>
                                        {{ $label }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══ STEP 4: Jadwal ═══ --}}
            <div class="wizard-panel" id="wPanel4">
                <div class="table-card" style="margin-bottom:0">
                    <div style="padding:20px 22px;border-bottom:1px solid var(--border)">
                        <div style="font-family:var(--ff-head);font-size:15px;font-weight:700;color:var(--tx)">Jadwal Proyek</div>
                        <div style="font-size:12px;color:var(--tx3);margin-top:3px">Rentang waktu pelaksanaan</div>
                    </div>
                    <div style="padding:20px 22px">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Tanggal Mulai</label>
                                <input class="form-input" type="date" name="tanggal_mulai"
                                    value="{{ old('tanggal_mulai') }}"
                                    id="f_mulai" onchange="updateDurasi()">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Estimasi Selesai</label>
                                <input class="form-input" type="date" name="tanggal_selesai"
                                    value="{{ old('tanggal_selesai') }}"
                                    id="f_selesai" onchange="updateDurasi()">
                                @error('tanggal_selesai')
                                <div class="field-error-msg">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group" style="grid-column:1/-1">
                                <div id="durasiPreview" style="display:none;padding:10px 14px;background:var(--brand3);border:1px solid rgba(124,86,48,.2);border-radius:8px;font-size:13px;color:var(--brand)"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══ STEP 5: Konfirmasi ═══ --}}
            <div class="wizard-panel" id="wPanel5">
                <div class="table-card" style="margin-bottom:0">
                    <div style="padding:20px 22px;border-bottom:1px solid var(--border)">
                        <div style="font-family:var(--ff-head);font-size:15px;font-weight:700;color:var(--tx)">Konfirmasi Data</div>
                        <div style="font-size:12px;color:var(--tx3);margin-top:3px">Periksa kembali sebelum menyimpan</div>
                    </div>
                    <div style="padding:20px 22px">
                        <div id="confirmSummary" style="display:grid;gap:10px"></div>
                    </div>
                </div>
            </div>

            {{-- Wizard Navigation --}}
            <div style="display:flex;gap:8px;justify-content:space-between;margin-top:14px">
                <button type="button" class="btn btn-ghost" id="btnBack"
                    onclick="wizardBack()" style="display:none">
                    ← Kembali
                </button>
                <div style="margin-left:auto;display:flex;gap:8px">
                    <a href="{{ route('projects.index') }}" class="btn btn-ghost" style="text-decoration:none">
                        Batal
                    </a>
                    <button type="button" class="btn btn-primary" id="btnNext" onclick="wizardNext()">
                        Lanjut →
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnSubmit" style="display:none">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                        </svg>
                        Simpan Proyek
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

@push('styles')
<style>
/* ── Wizard ─────────────────────────────── */
.wizard-progress {
    display:flex;align-items:center;margin-bottom:24px;
}
.wizard-step {
    display:flex;flex-direction:column;align-items:center;gap:5px;flex-shrink:0;
}
.wizard-step-circle {
    width:34px;height:34px;border-radius:50%;border:2px solid var(--border2);
    display:flex;align-items:center;justify-content:center;
    background:var(--bg2);color:var(--tx3);
    transition:all .2s;
}
.wizard-step.active .wizard-step-circle,
.wizard-step.done .wizard-step-circle {
    border-color:var(--brand);background:var(--brand);color:#fff;
}
.wizard-step-label {
    font-size:10px;color:var(--tx3);font-weight:500;white-space:nowrap;
}
.wizard-step.active .wizard-step-label { color:var(--brand);font-weight:700; }
.wizard-step.done .wizard-step-label   { color:var(--green); }
.wizard-step-line {
    flex:1;height:2px;background:var(--border2);margin:0 4px;margin-bottom:15px;
    transition:background .3s;
}
.wizard-step-line.done { background:var(--brand); }

/* ── Panel ──────────────────────────────── */
.wizard-panel { display:none; }
.wizard-panel.active { display:block; }

/* ── Form ───────────────────────────────── */
.field-error-msg {
    font-size:11.5px;color:var(--red);margin-top:4px;
    display:flex;align-items:center;gap:4px;
}
.form-input.is-invalid { border-color:var(--red) !important; }

/* ── Confirm summary ────────────────────── */
.confirm-row {
    display:flex;justify-content:space-between;align-items:flex-start;
    padding:8px 0;border-bottom:1px solid var(--border);
    font-size:13px;
}
.confirm-row:last-child { border-bottom:none; }
.confirm-lbl { color:var(--tx3);flex-shrink:0;width:140px; }
.confirm-val { color:var(--tx);font-weight:500;text-align:right; }
</style>
@endpush

@push('scripts')
<script>
// ── Wizard State ──────────────────────────────────────
const TOTAL_STEPS = 5;
let currentStep = 1;

// Re-open at last saved step if validation failed (server returned errors)
@if($errors->any())
  currentStep = 1; // fallback; bisa di-detect lebih presisi
@endif

function wizardGoTo(step) {
    // Hide all panels
    for (let i = 1; i <= TOTAL_STEPS; i++) {
        const p = document.getElementById('wPanel' + i);
        const s = document.getElementById('wStep'  + i);
        const l = document.getElementById('wLine'  + i);
        if (p) p.classList.remove('active');
        if (s) { s.classList.remove('active','done'); if (i < step) s.classList.add('done'); }
        if (l && i < TOTAL_STEPS) { l.classList.remove('done'); if (i < step) l.classList.add('done'); }
    }
    const panel = document.getElementById('wPanel' + step);
    const stepEl= document.getElementById('wStep'  + step);
    if (panel) panel.classList.add('active');
    if (stepEl) stepEl.classList.add('active');

    // Nav buttons
    document.getElementById('btnBack').style.display   = step > 1 ? 'block' : 'none';
    document.getElementById('btnNext').style.display   = step < TOTAL_STEPS ? 'block' : 'none';
    document.getElementById('btnSubmit').style.display = step === TOTAL_STEPS ? 'block' : 'none';

    if (step === TOTAL_STEPS) renderConfirmSummary();

    currentStep = step;
    // Persist to localStorage
    saveWizardDraft();
}

function wizardNext() {
    if (!validateStep(currentStep)) return;
    if (currentStep < TOTAL_STEPS) wizardGoTo(currentStep + 1);
}

function wizardBack() {
    if (currentStep > 1) wizardGoTo(currentStep - 1);
}

// ── Validation per step ───────────────────────────────
function validateStep(step) {
    let valid = true;
    const errors = [];

    if (step === 1) {
        const nama = document.getElementById('f_nama_proyek').value.trim();
        if (!nama) { errors.push('Nama proyek wajib diisi'); valid = false; }
    }
    if (step === 2) {
        const client = document.getElementById('f_client').value.trim();
        if (!client) { errors.push('Nama klien wajib diisi'); valid = false; }
    }
    if (step === 3) {
        const kontrak = getRawNumber(document.getElementById('f_kontrak').value);
        if (!kontrak || kontrak <= 0) { errors.push('Nilai kontrak wajib diisi dan lebih dari 0'); valid = false; }
    }
    if (step === 4) {
        const mulai   = document.getElementById('f_mulai').value;
        const selesai = document.getElementById('f_selesai').value;
        if (mulai && selesai && selesai < mulai) {
            errors.push('Tanggal selesai harus setelah tanggal mulai');
            valid = false;
        }
    }

    if (!valid) {
        // Tampilkan toast jika tersedia
        if (typeof toast === 'function') {
            toast(errors.join(' · '), 'red');
        } else {
            alert(errors.join('\n'));
        }
    }
    return valid;
}

// ── Confirm Summary ───────────────────────────────────
function renderConfirmSummary() {
    const rows = [
        ['Nama Proyek',    document.getElementById('f_nama_proyek').value],
        ['Tipe Pekerjaan', document.getElementById('f_tipe').value || '—'],
        ['Project Manager',document.getElementById('f_pm').value || '—'],
        ['Klien',          document.getElementById('f_client').value],
        ['Lokasi',         document.getElementById('f_lokasi').value || '—'],
        ['Nilai Kontrak',  'Rp ' + formatNumber(getRawNumber(document.getElementById('f_kontrak').value))],
        ['Retensi',        document.getElementById('f_retensi').value + '%'],
        ['Status Awal',    document.getElementById('f_status').options[document.getElementById('f_status').selectedIndex].text],
        ['Tanggal Mulai',  document.getElementById('f_mulai').value || '—'],
        ['Estimasi Selesai',document.getElementById('f_selesai').value || '—'],
        ['Keterangan',     document.getElementById('f_keterangan').value.substring(0,80) || '—'],
    ];
    const html = rows.map(([lbl,val]) =>
        `<div class="confirm-row"><span class="confirm-lbl">${lbl}</span><span class="confirm-val">${val}</span></div>`
    ).join('');
    document.getElementById('confirmSummary').innerHTML = html;
}

// ── Rupiah Formatter ──────────────────────────────────
function formatRupiah(el) {
    const raw = getRawNumber(el.value);
    el.value  = raw ? raw.toLocaleString('id-ID') : '';
    const prev = document.getElementById('kontrakPreview');
    if (prev && raw > 0) {
        const m = (raw / 1e9).toFixed(2);
        prev.textContent = '≈ Rp ' + m + ' Miliar';
    } else if (prev) {
        prev.textContent = '';
    }
}

function getRawNumber(val) {
    return parseFloat(String(val).replace(/\./g,'').replace(',','.')) || 0;
}

function formatNumber(n) {
    return n ? n.toLocaleString('id-ID') : '0';
}

// ── Durasi Calculator ─────────────────────────────────
function updateDurasi() {
    const mulai   = document.getElementById('f_mulai').value;
    const selesai = document.getElementById('f_selesai').value;
    const preview = document.getElementById('durasiPreview');
    if (!mulai || !selesai) { preview.style.display = 'none'; return; }
    const diff = Math.round((new Date(selesai) - new Date(mulai)) / 86400000);
    if (diff < 0) {
        preview.style.display = 'block';
        preview.style.background = 'rgba(192,57,43,.08)';
        preview.style.color = 'var(--red)';
        preview.textContent = '⚠ Tanggal selesai lebih awal dari tanggal mulai';
    } else {
        preview.style.display = 'block';
        preview.style.background = 'var(--brand3)';
        preview.style.color = 'var(--brand)';
        preview.textContent = `📅 Durasi: ${diff} hari (${Math.round(diff/7)} minggu / ${Math.round(diff/30)} bulan)`;
    }
}

// ── Draft via localStorage ────────────────────────────
function saveWizardDraft() {
    try {
        const draft = {
            nama_proyek: document.getElementById('f_nama_proyek')?.value,
            client:      document.getElementById('f_client')?.value,
            lokasi:      document.getElementById('f_lokasi')?.value,
            kontrak:     document.getElementById('f_kontrak')?.value,
            step:        currentStep,
        };
        localStorage.setItem('kp_proj_draft', JSON.stringify(draft));
    } catch(e) {}
}

function loadWizardDraft() {
    try {
        const raw = localStorage.getItem('kp_proj_draft');
        if (!raw) return;
        const d = JSON.parse(raw);
        if (d.nama_proyek) document.getElementById('f_nama_proyek').value = d.nama_proyek;
        if (d.client)      document.getElementById('f_client').value      = d.client;
        if (d.lokasi)      document.getElementById('f_lokasi').value      = d.lokasi;
        if (d.kontrak)     { document.getElementById('f_kontrak').value = d.kontrak; formatRupiah(document.getElementById('f_kontrak')); }
    } catch(e) {}
}

// ── Init ──────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    // Jika ada old() dari server (validasi gagal), format nilai kontrak
    const kontrakEl = document.getElementById('f_kontrak');
    if (kontrakEl && kontrakEl.value) formatRupiah(kontrakEl);

    // Bersihkan draft setelah form disubmit
    document.getElementById('projectForm').addEventListener('submit', function () {
        try { localStorage.removeItem('kp_proj_draft'); } catch(e) {}
    });

    wizardGoTo(1);
});
</script>
@endpush
@endsection
