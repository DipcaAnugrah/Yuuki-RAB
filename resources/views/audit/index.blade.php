@extends('layouts.app')
@section('title', 'Audit Trail')

@section('content')
{{-- Fix: pakai $auditStats bukan $stats (yang sudah dipakai sidebar) --}}
@php
    $auditStats = $auditStats ?? ['today' => 0, 'week' => 0, 'byActivity' => []];
@endphp

<div class="page active" id="page-audit-laravel">

    <div class="page-hd">
        <div class="page-hd-left">
            <div class="page-title">Audit Trail</div>
            <div class="page-desc">
                {{ number_format($auditStats['today'] ?? 0) }} aktivitas hari ini ·
                {{ number_format($auditStats['week'] ?? 0) }} minggu ini
            </div>
        </div>
        <div class="page-hd-cta">
            <button class="btn-cta-secondary" onclick="if(typeof toast==='function') toast('Export segera hadir di Fase 3','blue')">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                Export Log
            </button>
        </div>
    </div>

    {{-- Stats Strip --}}
    @if(!empty($auditStats['byActivity']))
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;margin-bottom:16px">
        @foreach($auditStats['byActivity'] as $actKey => $count)
        <div style="background:var(--bg2);border:1px solid var(--border2);
                    border-radius:var(--r-md);padding:10px 14px">
            <div style="font-size:10px;color:var(--tx4);margin-bottom:4px;
                        font-family:var(--ff-mono)">
                {{ str_replace('_', ' ', $actKey) }}
            </div>
            <div style="font-size:20px;font-weight:700;font-family:var(--ff-head);color:var(--tx)">
                {{ number_format($count) }}
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Filter --}}
    <form method="GET" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap">
        <select name="aktivitas" class="tb-select" onchange="this.form.submit()" style="width:190px">
            <option value="">Semua Aktivitas</option>
            @foreach([
                'create_project'   => 'Buat Proyek',
                'update_project'   => 'Update Proyek',
                'delete_project'   => 'Hapus Proyek',
                'create_boq_item'  => 'Tambah Item BOQ',
                'update_boq_item'  => 'Update Item BOQ',
                'delete_boq_item'  => 'Hapus Item BOQ',
                'create_division'  => 'Tambah Divisi',
                'create_version'   => 'Buat Versi',
                'lock_baseline'    => 'Kunci Baseline',
                'unlock_baseline'  => 'Buka Kunci',
                'restore_version'  => 'Restore Versi',
                'approve_action'   => 'Approval',
                'reject_action'    => 'Penolakan',
                'update_progress'  => 'Update Progress',
            ] as $val => $label)
            <option value="{{ $val }}"
                @selected(($filters['aktivitas'] ?? '') === $val)>
                {{ $label }}
            </option>
            @endforeach
        </select>

        <select name="project_id" class="tb-select" onchange="this.form.submit()" style="width:200px">
            <option value="">Semua Proyek</option>
            @foreach($projects as $proj)
            <option value="{{ $proj->id }}"
                @selected(($filters['project_id'] ?? '') == $proj->id)>
                {{ $proj->kode_proyek }} – {{ Str::limit($proj->nama_proyek, 22) }}
            </option>
            @endforeach
        </select>

        <input type="date" name="dari" class="form-input"
            style="width:145px;padding:6px 10px"
            value="{{ $filters['dari'] ?? '' }}"
            onchange="this.form.submit()">

        <input type="date" name="sampai" class="form-input"
            style="width:145px;padding:6px 10px"
            value="{{ $filters['sampai'] ?? '' }}"
            onchange="this.form.submit()">

        @if(array_filter($filters ?? []))
        <a href="{{ route('audit.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    {{-- Log Table --}}
    <div class="table-card">
        @if($logs->isEmpty())
        <div class="empty-state" style="padding:48px 0">
            <div class="empty-icon">📋</div>
            <div class="empty-title">Tidak ada log ditemukan</div>
            <div class="empty-desc">Coba ubah filter untuk melihat log lainnya</div>
        </div>
        @else
        <div style="display:flex;flex-direction:column">
            @foreach($logs as $log)
            <div style="display:flex;gap:12px;padding:12px 14px;
                border-bottom:1px solid var(--border);align-items:flex-start">

                {{-- Icon --}}
                <div style="width:32px;height:32px;border-radius:50%;
                    background:var(--bg2);border:1px solid var(--border);
                    display:flex;align-items:center;justify-content:center;
                    flex-shrink:0;font-size:14px">
                    {{ $log->icon }}
                </div>

                {{-- Content --}}
                <div style="flex:1;min-width:0">
                    <div style="font-size:13px;font-weight:500;color:var(--tx)">
                        {{ $log->deskripsi }}
                    </div>
                    <div style="display:flex;gap:12px;margin-top:4px;
                        flex-wrap:wrap;font-size:11px;color:var(--tx3)">
                        <span>👤 {{ $log->user?->name ?? 'System' }}</span>
                        @if($log->project)
                        <span>📁 {{ $log->project->kode_proyek }}</span>
                        @endif
                        <span style="font-family:var(--ff-mono);background:var(--bg2);
                            padding:1px 6px;border-radius:3px;font-size:10px;color:var(--tx4)">
                            {{ $log->aktivitas }}
                        </span>
                        @if($log->ip_address)
                        <span>🌐 {{ $log->ip_address }}</span>
                        @endif
                    </div>
                </div>

                {{-- Time --}}
                <div style="font-size:11px;color:var(--tx4);white-space:nowrap;flex-shrink:0">
                    <div>{{ $log->created_at->format('d M Y') }}</div>
                    <div style="font-family:var(--ff-mono)">{{ $log->created_at->format('H:i:s') }}</div>
                    <div style="margin-top:2px">{{ $log->created_at->diffForHumans() }}</div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($logs->hasPages())
        <div style="padding:12px 14px;border-top:1px solid var(--border);
            display:flex;align-items:center;justify-content:space-between">
            <div style="font-size:12px;color:var(--tx3)">
                {{ $logs->firstItem() }}–{{ $logs->lastItem() }} dari {{ $logs->total() }} log
            </div>
            <div style="display:flex;gap:4px">
                @if(!$logs->onFirstPage())
                <a href="{{ $logs->previousPageUrl() }}"
                   class="btn btn-ghost" style="font-size:12px;padding:5px 10px">← Prev</a>
                @endif
                @if($logs->hasMorePages())
                <a href="{{ $logs->nextPageUrl() }}"
                   class="btn btn-ghost" style="font-size:12px;padding:5px 10px">Next →</a>
                @endif
            </div>
        </div>
        @endif
        @endif
    </div>

</div>
@endsection