@extends('layouts.app')
@section('title', 'Compare RAB — ' . $project->nama_proyek)

@section('content')
<div class="page active">

    <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--tx3);margin-bottom:16px">
        <a href="{{ route('projects.versions.index', $project) }}" style="color:var(--tx3);text-decoration:none">Riwayat Revisi</a>
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        <span style="color:var(--tx)">Compare</span>
    </div>

    <div class="page-hd">
        <div class="page-hd-left">
            <div class="page-title">Compare RAB</div>
            <div class="page-desc">
                <span style="font-family:var(--ff-mono);color:var(--brand)">
                    {{ $comparison['version_a']->version_number }}
                </span>
                vs
                <span style="font-family:var(--ff-mono);color:var(--brand)">
                    {{ $comparison['version_b']->version_number }}
                </span>
            </div>
        </div>
    </div>

    {{-- Summary Header --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px">
        @foreach([['version_a','total_a'], ['version_b','total_b']] as [$vKey,$tKey])
        @php $ver = $comparison[$vKey]; @endphp
        <div class="table-card" style="padding:14px 18px;border-left:3px solid var(--brand)">
            <div style="font-family:var(--ff-mono);font-size:18px;font-weight:700;color:var(--brand)">
                {{ $ver->version_number }}
            </div>
            <div style="font-size:12px;color:var(--tx3);margin-top:4px">{{ $ver->catatan_revisi }}</div>
            <div style="font-size:11px;color:var(--tx4);margin-top:2px">
                {{ $ver->tanggal_revisi->format('d M Y') }} · {{ $ver->creator?->name }}
            </div>
            <div style="margin-top:10px;font-size:13px;font-weight:700;font-family:var(--ff-mono)">
                Total RAB: Rp {{ number_format($comparison[$tKey]/1e9, 2) }}M
            </div>
        </div>
        @endforeach
    </div>

    {{-- Selisih Total --}}
    @php
    $selisihTotal = $comparison['total_b'] - $comparison['total_a'];
    $pctTotal = $comparison['total_a'] > 0
        ? round(($selisihTotal / $comparison['total_a']) * 100, 1) : 0;
    $over = $selisihTotal > 0;
    @endphp
    <div style="padding:12px 16px;border-radius:8px;margin-bottom:16px;
        background:{{ $over ? 'rgba(192,57,43,.08)' : 'rgba(46,125,82,.08)' }};
        border:1px solid {{ $over ? 'rgba(192,57,43,.2)' : 'rgba(46,125,82,.2)' }}">
        <div style="font-size:13px;font-weight:600;color:{{ $over ? 'var(--red)' : 'var(--green)' }}">
            {{ $comparison['version_b']->version_number }} vs {{ $comparison['version_a']->version_number }}:
            {{ $over ? '+' : '' }}Rp {{ number_format($selisihTotal/1e6, 1) }}M
            ({{ $over ? '+' : '' }}{{ $pctTotal }}%)
        </div>
        <div style="font-size:11.5px;color:var(--tx3);margin-top:3px">
            {{ $over ? 'Nilai RAB meningkat dari versi sebelumnya' : 'Nilai RAB menurun dari versi sebelumnya' }}
        </div>
    </div>

    {{-- Diff Table --}}
    <div class="table-card">
        <div style="padding:12px 14px;border-bottom:1px solid var(--border)">
            <span class="table-title">Perbandingan per Divisi</span>
        </div>
        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Divisi</th>
                        <th style="text-align:right">{{ $comparison['version_a']->version_number }}</th>
                        <th style="text-align:right">{{ $comparison['version_b']->version_number }}</th>
                        <th style="text-align:right">Selisih</th>
                        <th style="text-align:right">%</th>
                        <th style="text-align:center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($comparison['diff'] as $row)
                    @php
                    $statusColor = match($row['status']) {
                        'added'   => 'var(--green)',
                        'removed' => 'var(--red)',
                        'changed' => 'var(--amber)',
                        default   => 'var(--tx3)',
                    };
                    $statusLabel = match($row['status']) {
                        'added'   => '➕ Baru',
                        'removed' => '🗑️ Dihapus',
                        'changed' => '✏️ Berubah',
                        default   => '✓ Sama',
                    };
                    @endphp
                    <tr style="{{ $row['status'] === 'same' ? 'opacity:.6' : '' }}">
                        <td style="font-weight:{{ $row['status'] !== 'same' ? '600' : '400' }}">
                            {{ $row['divisi'] }}
                        </td>
                        <td style="text-align:right;font-family:var(--ff-mono);font-size:12px">
                            {{ $row['total_a'] > 0 ? 'Rp '.number_format($row['total_a']/1e6,1).'M' : '—' }}
                        </td>
                        <td style="text-align:right;font-family:var(--ff-mono);font-size:12px">
                            {{ $row['total_b'] > 0 ? 'Rp '.number_format($row['total_b']/1e6,1).'M' : '—' }}
                        </td>
                        <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;
                                   color:{{ $row['selisih'] > 0 ? 'var(--red)' : ($row['selisih'] < 0 ? 'var(--green)' : 'var(--tx3)') }}">
                            @if($row['selisih'] != 0)
                                {{ $row['selisih'] > 0 ? '+' : '' }}Rp {{ number_format($row['selisih']/1e6,1) }}M
                            @else —
                            @endif
                        </td>
                        <td style="text-align:right;font-size:11px;color:{{ $statusColor }}">
                            @if($row['pct'] !== null && $row['pct'] != 0)
                                {{ $row['pct'] > 0 ? '+' : '' }}{{ $row['pct'] }}%
                            @else —
                            @endif
                        </td>
                        <td style="text-align:center;font-size:11px;color:{{ $statusColor }}">
                            {{ $statusLabel }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="font-weight:700;border-top:2px solid var(--border)">
                        <td>TOTAL</td>
                        <td style="text-align:right;font-family:var(--ff-mono)">
                            Rp {{ number_format($comparison['total_a']/1e9,2) }}M
                        </td>
                        <td style="text-align:right;font-family:var(--ff-mono)">
                            Rp {{ number_format($comparison['total_b']/1e9,2) }}M
                        </td>
                        <td style="text-align:right;font-family:var(--ff-mono);
                                   color:{{ $selisihTotal > 0 ? 'var(--red)' : 'var(--green)' }}">
                            {{ $selisihTotal > 0 ? '+' : '' }}Rp {{ number_format($selisihTotal/1e6,1) }}M
                        </td>
                        <td style="text-align:right;color:{{ $selisihTotal > 0 ? 'var(--red)' : 'var(--green)' }}">
                            {{ $pctTotal > 0 ? '+' : '' }}{{ $pctTotal }}%
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</div>
@endsection
