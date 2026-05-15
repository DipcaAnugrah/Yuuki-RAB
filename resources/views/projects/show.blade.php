@extends('layouts.app')
@section('title', $project->nama_proyek)

@section('content')
<div class="page active" id="page-proj-show">

    {{-- Breadcrumb --}}
    <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--tx3);margin-bottom:16px">
        <a href="{{ route('projects.index') }}" style="color:var(--tx3);text-decoration:none">Proyek</a>
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="9 18 15 12 9 6"/>
        </svg>
        <span style="color:var(--tx)">{{ $project->nama_proyek }}</span>
    </div>

    {{-- Flash --}}
    @if(session('success'))
    <div class="kp-alert kp-alert-success" style="display:flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;margin-bottom:14px;font-size:13px;background:rgba(46,125,82,.1);border:1px solid rgba(46,125,82,.25);color:var(--green)">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- Header --}}
    <div class="page-hd">
        <div class="page-hd-left">
            <div style="display:flex;align-items:center;gap:10px">
                <div class="page-title">{{ $project->nama_proyek }}</div>
                <span class="status-pill {{ $project->status_class }}">{{ $project->status_label }}</span>
            </div>
            <div class="page-desc">
                {{ $project->kode_proyek }} · {{ $project->client }}
                @if($project->lokasi) · 📍 {{ $project->lokasi }} @endif
            </div>
        </div>
        <div class="page-hd-cta">
            <a href="{{ route('boq.index', $project) }}"
               class="btn-cta-secondary" style="text-decoration:none;display:flex;align-items:center;gap:6px">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
                Buka BOQ
            </a>
            @can('update', $project)
            <a href="{{ route('projects.edit', $project) }}"
               class="btn-cta-primary" style="text-decoration:none;display:flex;align-items:center;gap:6px">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
                Edit Proyek
            </a>
            @endcan
        </div>
    </div>

    {{-- Info Grid --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px;margin-bottom:18px">

        {{-- Info Proyek --}}
        <div class="table-card" style="margin-bottom:0;padding:16px 18px">
            <div style="font-size:11px;font-weight:700;color:var(--tx3);text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px">
                Informasi Proyek
            </div>
            @php
            $infoRows = [
                ['Kode',         $project->kode_proyek],
                ['Tipe',         $project->tipe_pekerjaan ?? '—'],
                ['Project Manager', $project->project_manager ?? '—'],
                ['Klien',        $project->client],
                ['Lokasi',       $project->lokasi ?? '—'],
                ['Dibuat oleh',  $project->creator?->name ?? '—'],
            ];
            @endphp
            @foreach($infoRows as [$lbl, $val])
            <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid var(--border);font-size:12.5px">
                <span style="color:var(--tx3)">{{ $lbl }}</span>
                <span style="color:var(--tx);font-weight:500;text-align:right;max-width:200px">{{ $val }}</span>
            </div>
            @endforeach
        </div>

        {{-- Jadwal & Progress --}}
        <div class="table-card" style="margin-bottom:0;padding:16px 18px">
            <div style="font-size:11px;font-weight:700;color:var(--tx3);text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px">
                Jadwal & Progress
            </div>
            <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid var(--border);font-size:12.5px">
                <span style="color:var(--tx3)">Tanggal Mulai</span>
                <span style="color:var(--tx);font-weight:500">
                    {{ $project->tanggal_mulai?->format('d M Y') ?? '—' }}
                </span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid var(--border);font-size:12.5px">
                <span style="color:var(--tx3)">Est. Selesai</span>
                <span style="color:var(--tx);font-weight:500">
                    {{ $project->tanggal_selesai?->format('d M Y') ?? '—' }}
                </span>
            </div>
            @if($project->durasi_hari)
            <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid var(--border);font-size:12.5px">
                <span style="color:var(--tx3)">Durasi</span>
                <span style="color:var(--tx);font-weight:500">{{ $project->durasi_hari }} hari</span>
            </div>
            @endif

            {{-- Progress Bar --}}
            <div style="margin-top:12px">
                <div style="display:flex;justify-content:space-between;margin-bottom:5px;font-size:12px">
                    <span style="color:var(--tx3)">Progress Fisik</span>
                    <span style="font-weight:700;color:var(--tx)" id="progDisplay">{{ $project->progress }}%</span>
                </div>
                <div class="prog-bar" style="height:8px">
                    <div class="prog-fill" id="progFill"
                        style="width:{{ $project->progress }}%;height:8px;
                        background:{{ $project->progress >= 90 ? 'var(--green)' : ($project->progress >= 60 ? 'var(--blue)' : ($project->progress >= 30 ? 'var(--amber)' : 'var(--red)')) }}">
                    </div>
                </div>
                @can('updateProgress', $project)
                <div style="margin-top:8px;display:flex;gap:6px;align-items:center">
                    <input type="range" id="progSlider" min="0" max="100"
                        value="{{ $project->progress }}"
                        style="flex:1;accent-color:var(--brand)"
                        oninput="updateProgPreviewLocal(this.value)">
                    <button class="btn btn-ghost" style="font-size:11px;padding:4px 10px"
                        onclick="saveProgress()">
                        Simpan
                    </button>
                </div>
                @endcan
            </div>
        </div>

        {{-- Keuangan --}}
        <div class="table-card" style="margin-bottom:0;padding:16px 18px">
            <div style="font-size:11px;font-weight:700;color:var(--tx3);text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px">
                Keuangan
            </div>
            @php
            $totalRab   = $project->total_rab;
            $totalReal  = $project->total_realisasi;
            $deviasi    = $project->deviasi;
            $serapan    = $project->serapan_pct;
            $over       = $project->is_over_budget;
            @endphp
            <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid var(--border);font-size:12.5px">
                <span style="color:var(--tx3)">Nilai Kontrak</span>
                <span style="color:var(--tx);font-weight:700;font-family:var(--ff-mono)">
                    Rp {{ number_format($project->nilai_kontrak, 0, ',', '.') }}
                </span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid var(--border);font-size:12.5px">
                <span style="color:var(--tx3)">Total RAB (BOQ)</span>
                <span style="color:var(--tx);font-weight:700;font-family:var(--ff-mono)">
                    {{ $totalRab > 0 ? 'Rp ' . number_format($totalRab, 0, ',', '.') : '—' }}
                </span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid var(--border);font-size:12.5px">
                <span style="color:var(--tx3)">Total Realisasi</span>
                <span style="font-weight:700;font-family:var(--ff-mono);color:{{ $over ? 'var(--red)' : 'var(--tx)' }}">
                    {{ $totalReal > 0 ? 'Rp ' . number_format($totalReal, 0, ',', '.') : '—' }}
                </span>
            </div>
            @if($totalRab > 0)
            <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid var(--border);font-size:12.5px">
                <span style="color:var(--tx3)">Deviasi</span>
                <span style="font-weight:700;font-family:var(--ff-mono);color:{{ $over ? 'var(--red)' : 'var(--green)' }}">
                    {{ $over ? '−' : '+' }}Rp {{ number_format(abs($deviasi), 0, ',', '.') }}
                </span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:5px 0;font-size:12.5px">
                <span style="color:var(--tx3)">Serapan Anggaran</span>
                <span style="font-weight:700;color:{{ $over ? 'var(--red)' : 'var(--brand)' }}">
                    {{ $serapan }}%
                </span>
            </div>
            @endif
        </div>

    </div>

    {{-- Keterangan --}}
    @if($project->keterangan)
    <div class="table-card" style="padding:14px 18px;margin-bottom:14px">
        <div style="font-size:11px;font-weight:700;color:var(--tx3);text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px">
            Keterangan / Scope
        </div>
        <div style="font-size:13px;color:var(--tx2);line-height:1.6">
            {{ $project->keterangan }}
        </div>
    </div>
    @endif

    {{-- BOQ Summary --}}
    @if($project->divisions->count() > 0)
    <div class="table-card">
        <div style="padding:12px 14px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
            <span class="table-title">Ringkasan BOQ ({{ $project->divisions->count() }} divisi)</span>
            <a href="{{ route('boq.index', $project) }}"
               style="font-size:12px;color:var(--brand);text-decoration:none">
                Buka BOQ Lengkap →
            </a>
        </div>
        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Divisi</th>
                        <th style="text-align:right">Item</th>
                        <th style="text-align:right">Sub Total RAB</th>
                        <th style="text-align:right">Realisasi</th>
                        <th style="text-align:right">% Serapan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($project->divisions as $div)
                    @php
                    $divTotal = $div->items->sum('subtotal');
                    $divReal  = $div->items->sum('realisasi');
                    $divSerapan = $divTotal > 0 ? round($divReal/$divTotal*100,1) : 0;
                    $divOver = $divReal > $divTotal && $divTotal > 0;
                    @endphp
                    <tr>
                        <td style="font-weight:500">{{ $div->nama_divisi }}</td>
                        <td style="text-align:right;color:var(--tx3)">{{ $div->items->count() }}</td>
                        <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;font-weight:600">
                            Rp {{ number_format($divTotal, 0, ',', '.') }}
                        </td>
                        <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;
                                   color:{{ $divOver ? 'var(--red)' : ($divReal>0 ? 'var(--green)' : 'var(--tx3)') }}">
                            {{ $divReal > 0 ? 'Rp '.number_format($divReal,0,',','.') : '—' }}
                        </td>
                        <td style="text-align:right">
                            <div style="display:flex;align-items:center;gap:8px;justify-content:flex-end">
                                <span style="font-size:11px;font-family:var(--ff-mono);
                                             color:{{ $divOver ? 'var(--red)' : 'var(--tx3)' }}">
                                    {{ $divSerapan }}%
                                </span>
                                <div class="prog-bar" style="width:60px">
                                    <div class="prog-fill"
                                        style="width:{{ min(100,$divSerapan) }}%;
                                        background:{{ $divOver ? 'var(--red)' : 'var(--green)' }}">
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="table-card" style="padding:32px;text-align:center">
        <div style="color:var(--tx3);font-size:13px">
            BOQ belum tersedia untuk proyek ini.
        </div>
        @can('update', $project)
        <a href="{{ route('boq.index', $project) }}"
           class="btn btn-primary" style="display:inline-flex;margin-top:12px;text-decoration:none">
            Buat BOQ Sekarang
        </a>
        @endcan
    </div>
    @endif

</div>

@push('scripts')
<script>
function updateProgPreviewLocal(val) {
    document.getElementById('progDisplay').textContent = val + '%';
    const fill = document.getElementById('progFill');
    fill.style.width = val + '%';
    fill.style.background = val >= 90 ? 'var(--green)' : val >= 60 ? 'var(--blue)' : val >= 30 ? 'var(--amber)' : 'var(--red)';
}

async function saveProgress() {
    const val  = document.getElementById('progSlider')?.value;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    try {
        const res = await fetch('{{ route("projects.update-progress", $project) }}', {
            method: 'PATCH',
            headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN':csrf, 'Accept':'application/json' },
            body: JSON.stringify({ progress: parseInt(val) }),
        });
        const data = await res.json();
        if (data.success) {
            if (typeof toast === 'function') toast('Progress berhasil disimpan: ' + data.progress + '%', 'green');
        }
    } catch(e) {
        if (typeof toast === 'function') toast('Gagal menyimpan progress', 'red');
    }
}
</script>
@endpush
@endsection
