@extends('layouts.app')
@section('title', 'Edit — ' . $project->nama_proyek)

@section('content')
<div class="page active" id="page-edit-project">

    {{-- Breadcrumb --}}
    <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--tx3);margin-bottom:16px">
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
        <span style="color:var(--tx)">Edit</span>
    </div>

    <div style="max-width:680px">
        <div class="page-hd">
            <div class="page-hd-left">
                <div class="page-title">Edit Proyek</div>
                <div class="page-desc">{{ $project->kode_proyek }}</div>
            </div>
        </div>

        @if($errors->any())
        <div style="padding:10px 14px;border-radius:8px;background:rgba(192,57,43,.08);border:1px solid rgba(192,57,43,.22);color:var(--red);font-size:12.5px;margin-bottom:14px">
            <strong>Terdapat kesalahan:</strong>
            <ul style="margin:6px 0 0 16px;line-height:1.8">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('projects.update', $project) }}">
            @csrf @method('PUT')

            <div class="table-card" style="padding:20px 22px;margin-bottom:14px">
                <div style="font-family:var(--ff-head);font-size:14px;font-weight:700;margin-bottom:14px">
                    Informasi Dasar
                </div>
                <div class="form-row">
                    <div class="form-group" style="grid-column:1/-1">
                        <label class="form-label">Nama Proyek <span style="color:var(--red)">*</span></label>
                        <input class="form-input @error('nama_proyek') is-invalid @enderror"
                            type="text" name="nama_proyek"
                            value="{{ old('nama_proyek', $project->nama_proyek) }}">
                        @error('nama_proyek') <div class="field-error-msg">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tipe Pekerjaan</label>
                        <select class="form-select" name="tipe_pekerjaan">
                            <option value="">— Pilih —</option>
                            @foreach($tipeOptions as $tipe)
                            <option value="{{ $tipe }}"
                                @selected(old('tipe_pekerjaan', $project->tipe_pekerjaan) === $tipe)>
                                {{ $tipe }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Project Manager</label>
                        <input class="form-input" type="text" name="project_manager"
                            value="{{ old('project_manager', $project->project_manager) }}">
                    </div>
                </div>
            </div>

            <div class="table-card" style="padding:20px 22px;margin-bottom:14px">
                <div style="font-family:var(--ff-head);font-size:14px;font-weight:700;margin-bottom:14px">
                    Klien & Lokasi
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Klien / Owner <span style="color:var(--red)">*</span></label>
                        <input class="form-input @error('client') is-invalid @enderror"
                            type="text" name="client"
                            value="{{ old('client', $project->client) }}">
                        @error('client') <div class="field-error-msg">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Lokasi</label>
                        <input class="form-input" type="text" name="lokasi"
                            value="{{ old('lokasi', $project->lokasi) }}">
                    </div>
                </div>
            </div>

            <div class="table-card" style="padding:20px 22px;margin-bottom:14px">
                <div style="font-family:var(--ff-head);font-size:14px;font-weight:700;margin-bottom:14px">
                    Kontrak & Status
                </div>
                <div class="form-row">
                    <div class="form-group" style="grid-column:1/-1">
                        <label class="form-label">Nilai Kontrak (Rp) <span style="color:var(--red)">*</span></label>
                        <input class="form-input @error('nilai_kontrak') is-invalid @enderror"
                            type="text" name="nilai_kontrak" id="editKontrak"
                            value="{{ old('nilai_kontrak', number_format($project->nilai_kontrak, 0, ',', '.')) }}"
                            oninput="formatRupiahEdit(this)">
                        @error('nilai_kontrak') <div class="field-error-msg">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            @foreach($statusOptions as $val => $label)
                            <option value="{{ $val }}" @selected(old('status', $project->status) === $val)>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Progress (%)</label>
                        <input class="form-input" type="number" name="progress" min="0" max="100"
                            value="{{ old('progress', $project->progress) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Retensi (%)</label>
                        <input class="form-input" type="number" name="retensi_pct" min="0" max="100"
                            value="{{ old('retensi_pct', $project->retensi_pct) }}">
                    </div>
                </div>
            </div>

            <div class="table-card" style="padding:20px 22px;margin-bottom:14px">
                <div style="font-family:var(--ff-head);font-size:14px;font-weight:700;margin-bottom:14px">
                    Jadwal
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai</label>
                        <input class="form-input" type="date" name="tanggal_mulai"
                            value="{{ old('tanggal_mulai', $project->tanggal_mulai?->format('Y-m-d')) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Estimasi Selesai</label>
                        <input class="form-input" type="date" name="tanggal_selesai"
                            value="{{ old('tanggal_selesai', $project->tanggal_selesai?->format('Y-m-d')) }}">
                        @error('tanggal_selesai') <div class="field-error-msg">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="table-card" style="padding:20px 22px;margin-bottom:14px">
                <div class="form-group">
                    <label class="form-label">Keterangan / Scope</label>
                    <textarea class="form-input" name="keterangan" rows="4"
                        style="resize:vertical;line-height:1.5">{{ old('keterangan', $project->keterangan) }}</textarea>
                </div>
            </div>

            <div style="display:flex;gap:8px;justify-content:flex-end">
                <a href="{{ route('projects.show', $project) }}"
                   class="btn btn-ghost" style="text-decoration:none">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
.field-error-msg { font-size:11.5px;color:var(--red);margin-top:4px; }
.form-input.is-invalid { border-color:var(--red) !important; }
</style>
@endpush

@push('scripts')
<script>
function formatRupiahEdit(el) {
    const raw = parseFloat(String(el.value).replace(/\./g,'').replace(',','.')) || 0;
    el.value  = raw ? raw.toLocaleString('id-ID') : '';
}
</script>
@endpush
@endsection
