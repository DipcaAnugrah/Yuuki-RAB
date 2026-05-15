@extends('layouts.app')
@section('title', 'Proyek')

@section('content')
<div class="page active" id="page-proyek-laravel">

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="kp-alert kp-alert-success" id="flashAlert">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <polyline points="20 6 9 17 4 12"/>
        </svg>
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" style="margin-left:auto;opacity:.6">✕</button>
    </div>
    @endif

    @if(session('error'))
    <div class="kp-alert kp-alert-error" id="flashAlert">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <span>{{ session('error') }}</span>
        <button onclick="this.parentElement.remove()" style="margin-left:auto;opacity:.6">✕</button>
    </div>
    @endif

    {{-- Page Header --}}
    <div class="page-hd">
        <div class="page-hd-left">
            <div class="page-title">Manajemen Proyek</div>
            <div class="page-desc">
                Total {{ $stats['total'] }} proyek ·
                {{ $stats['running'] }} berjalan ·
                Nilai kontrak {{ 'Rp ' . number_format($stats['total_kontrak'] / 1e9, 1) . 'M' }}
            </div>
        </div>
        <div class="page-hd-cta">
            @can('create', App\Models\Project::class)
            <a href="{{ route('projects.create') }}" class="btn-cta-primary" style="display:flex;align-items:center;gap:6px;text-decoration:none">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Tambah Proyek
            </a>
            @endcan
        </div>
    </div>

    {{-- Stats Strip --}}
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:18px">
        @php
        $statCards = [
            ['label'=>'Total Proyek',   'val'=>$stats['total'],         'color'=>'var(--blue)',  'icon'=>'M3 7h18M3 12h18M3 17h10'],
            ['label'=>'Sedang Berjalan','val'=>$stats['running'],        'color'=>'var(--green)', 'icon'=>'M22 12h-4l-3 9L9 3l-3 9H2'],
            ['label'=>'Nilai Kontrak',  'val'=>'Rp '.number_format($stats['total_kontrak']/1e9,1).'M', 'color'=>'var(--brand)', 'icon'=>'M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6'],
            ['label'=>'Item BOQ',       'val'=>number_format($stats['total_boq_item']), 'color'=>'var(--purple)', 'icon'=>'M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6M9 13h6M9 17h4'],
        ];
        @endphp
        @foreach($statCards as $card)
        <div style="background:var(--bg2);border:1px solid var(--border2);border-radius:var(--r-lg);padding:14px 16px">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px">
                <div style="width:28px;height:28px;border-radius:7px;background:{{ $card['color'] }}1a;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="{{ $card['color'] }}" stroke-width="2">
                        <path d="{{ $card['icon'] }}"/>
                    </svg>
                </div>
                <div style="font-size:11px;color:var(--tx3)">{{ $card['label'] }}</div>
            </div>
            <div style="font-size:22px;font-weight:800;font-family:var(--ff-head);color:var(--tx)">{{ $card['val'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('projects.index') }}" id="filterForm">
        <div style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap">
            <div class="search-box" style="flex:1;min-width:200px">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" name="search" placeholder="Cari nama proyek, klien, kode..."
                    value="{{ $filters['search'] ?? '' }}"
                    onchange="this.form.submit()">
            </div>

            {{-- Filter Status --}}
            <select name="status" class="tb-select" onchange="this.form.submit()" style="width:150px">
                <option value="">Semua Status</option>
                @foreach(App\Models\Project::statusOptions() as $val => $label)
                <option value="{{ $val }}" @selected(($filters['status'] ?? '') === $val)>
                    {{ $label }}
                </option>
                @endforeach
            </select>

            {{-- Sort --}}
            <select name="sort" class="tb-select" onchange="this.form.submit()" style="width:160px">
                <option value="created_at" @selected(($filters['sort']??'created_at')==='created_at')>Terbaru</option>
                <option value="nama_proyek" @selected(($filters['sort']??'')==='nama_proyek')>Nama A-Z</option>
                <option value="nilai_kontrak" @selected(($filters['sort']??'')==='nilai_kontrak')>Nilai Kontrak</option>
                <option value="progress" @selected(($filters['sort']??'')==='progress')>Progress</option>
            </select>

            @if(!empty($filters['search']) || !empty($filters['status']))
            <a href="{{ route('projects.index') }}" class="btn btn-ghost" style="white-space:nowrap">Reset</a>
            @endif
        </div>
    </form>

    {{-- Project Table --}}
    <div class="table-card">
        @if($projects->isEmpty())
        <div class="empty-state" style="padding:48px 0">
            <div class="empty-icon">📋</div>
            <div class="empty-title">Tidak ada proyek ditemukan</div>
            <div class="empty-desc">
                @if(!empty($filters['search']) || !empty($filters['status']))
                    Coba ubah filter atau kata kunci pencarian
                @else
                    Belum ada proyek. Klik "Tambah Proyek" untuk memulai.
                @endif
            </div>
            @can('create', App\Models\Project::class)
            <a href="{{ route('projects.create') }}" class="empty-btn" style="text-decoration:none">
                + Tambah Proyek Pertama
            </a>
            @endcan
        </div>
        @else
        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Proyek</th>
                        <th>Status</th>
                        <th>Progress</th>
                        <th>PM</th>
                        <th style="text-align:right">Nilai Kontrak</th>
                        <th style="text-align:right">Jadwal</th>
                        <th style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($projects as $project)
                    <tr>
                        <td>
                            <div style="font-weight:600;color:var(--tx)">{{ $project->nama_proyek }}</div>
                            <div style="font-size:10.5px;color:var(--tx3);margin-top:1px">
                                {{ $project->kode_proyek }} · {{ $project->client }}
                            </div>
                            @if($project->lokasi)
                            <div style="font-size:10px;color:var(--tx4)">📍 {{ $project->lokasi }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="status-pill {{ $project->status_class }}">
                                {{ $project->status_label }}
                            </span>
                        </td>
                        <td style="min-width:100px">
                            <div style="font-size:10.5px;color:var(--tx3);margin-bottom:3px">{{ $project->progress }}%</div>
                            <div class="prog-bar">
                                <div class="prog-fill" style="width:{{ $project->progress }}%;background:{{ $project->progress >= 90 ? 'var(--green)' : ($project->progress >= 60 ? 'var(--blue)' : ($project->progress >= 30 ? 'var(--amber)' : 'var(--red)')) }}"></div>
                            </div>
                        </td>
                        <td style="font-size:12px;color:var(--tx2)">
                            {{ $project->project_manager ?? '—' }}
                        </td>
                        <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;font-weight:600">
                            Rp {{ number_format($project->nilai_kontrak / 1e9, 2) }}M
                        </td>
                        <td style="text-align:right;font-size:11px;color:var(--tx3)">
                            @if($project->tanggal_mulai)
                            {{ $project->tanggal_mulai->format('d M Y') }}<br>
                            <span style="color:var(--tx4)">s/d {{ $project->tanggal_selesai?->format('d M Y') ?? '—' }}</span>
                            @else
                            <span style="color:var(--tx4)">—</span>
                            @endif
                        </td>
                        <td style="text-align:center">
                            <div style="display:flex;gap:4px;justify-content:center">
                                <a href="{{ route('projects.show', $project) }}"
                                   class="tb-btn icon" title="Detail" style="text-decoration:none">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </a>
                                @can('update', $project)
                                <a href="{{ route('projects.edit', $project) }}"
                                   class="tb-btn icon" title="Edit" style="text-decoration:none">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </a>
                                <a href="{{ route('boq.index', $project) }}"
                                   class="tb-btn icon" title="BOQ" style="text-decoration:none">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                                        <polyline points="14 2 14 8 20 8"/>
                                        <line x1="9" y1="13" x2="15" y2="13"/>
                                        <line x1="9" y1="17" x2="12" y2="17"/>
                                    </svg>
                                </a>
                                @endcan
                                @can('delete', $project)
                                <form method="POST" action="{{ route('projects.destroy', $project) }}"
                                      onsubmit="return confirm('Hapus proyek \"{{ addslashes($project->nama_proyek) }}\"?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="tb-btn icon" title="Hapus"
                                            style="color:var(--red)">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                                            <path d="M10 11v6M14 11v6"/>
                                        </svg>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($projects->hasPages())
        <div style="padding:12px 14px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
            <div style="font-size:12px;color:var(--tx3)">
                Menampilkan {{ $projects->firstItem() }}–{{ $projects->lastItem() }}
                dari {{ $projects->total() }} proyek
            </div>
            <div style="display:flex;gap:4px">
                @if($projects->onFirstPage())
                    <span class="btn btn-ghost" style="opacity:.4;cursor:default;padding:5px 10px;font-size:12px">← Prev</span>
                @else
                    <a href="{{ $projects->previousPageUrl() }}" class="btn btn-ghost" style="padding:5px 10px;font-size:12px">← Prev</a>
                @endif

                @if($projects->hasMorePages())
                    <a href="{{ $projects->nextPageUrl() }}" class="btn btn-ghost" style="padding:5px 10px;font-size:12px">Next →</a>
                @else
                    <span class="btn btn-ghost" style="opacity:.4;cursor:default;padding:5px 10px;font-size:12px">Next →</span>
                @endif
            </div>
        </div>
        @endif

        @endif {{-- end if projects not empty --}}
    </div>
</div>

<style>
.kp-alert {
    display:flex;align-items:center;gap:8px;padding:10px 14px;
    border-radius:8px;margin-bottom:14px;font-size:13px;
}
.kp-alert-success {
    background:rgba(46,125,82,.1);border:1px solid rgba(46,125,82,.25);color:var(--green);
}
.kp-alert-error {
    background:rgba(192,57,43,.08);border:1px solid rgba(192,57,43,.22);color:var(--red);
}
</style>
@endsection
