@extends('layouts.app')
@section('title', 'Approval Management')

@section('content')
@php $isStaff = auth()->user()->isStaff(); @endphp

<div class="page active" id="page-approvals">

    <div class="page-hd">
        <div class="page-hd-left">
            <div class="page-title">
                {{ $isStaff ? 'Approval Saya' : 'Approval & Persetujuan' }}
            </div>
            <div class="page-desc">
                @if($isStaff)
                    <span style="color:var(--amber);font-weight:600">{{ $apprStats['pending'] }} menunggu review</span>
                    · total {{ ($apprStats['pending'] + $apprStats['approved'] + $apprStats['rejected']) }} diajukan
                @else
                    <span style="color:var(--amber);font-weight:600">{{ $apprStats['pending'] }} pending</span>
                    @if($apprStats['oldest_pending_minutes'] > 0)
                    · terlama {{ $apprStats['oldest_pending_minutes'] >= 60
                        ? round($apprStats['oldest_pending_minutes']/60).' jam'
                        : $apprStats['oldest_pending_minutes'].' menit' }}
                    @endif
                @endif
            </div>
        </div>
    </div>

    {{-- Banner info untuk staff --}}
    @if($isStaff)
    <div style="display:flex;align-items:center;gap:10px;padding:10px 14px;background:rgba(31,97,141,.07);
                border:1px solid rgba(31,97,141,.2);border-radius:8px;margin-bottom:16px;font-size:12.5px;color:#1F618D">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <span>Anda hanya dapat melihat approval yang <strong>Anda ajukan sendiri</strong>. Approval &amp; penolakan dilakukan oleh Admin atau Manager.</span>
    </div>
    @endif

    {{-- Stats --}}
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:18px">
        @php $statCards = [
            ['Pending',   $apprStats['pending'],  'var(--amber)', 'var(--amber-soft)'],
            ['Disetujui' . ($isStaff ? '' : ' Hari Ini'), $apprStats['approved'], 'var(--green)', 'var(--green-soft)'],
            ['Ditolak'   . ($isStaff ? '' : ' Hari Ini'), $apprStats['rejected'],  'var(--red)',   'var(--red-soft)'],
        ]; @endphp
        @foreach($statCards as [$lbl,$val,$color,$bg])
        <div style="background:var(--bg2);border:1px solid var(--border2);border-radius:var(--r-lg);padding:14px 16px">
            <div style="font-size:11px;color:var(--tx3);margin-bottom:6px">{{ $lbl }}</div>
            <div style="font-size:24px;font-weight:800;font-family:var(--ff-head);color:{{ $color }}">{{ $val }}</div>
        </div>
        @endforeach
    </div>

    {{-- Filter --}}
    <form method="GET" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap">
        <select name="status" class="tb-select" onchange="this.form.submit()" style="width:140px">
            <option value="">Semua Status</option>
            <option value="pending"   @selected(($filters['status']??'')==='pending')>Pending</option>
            <option value="approved"  @selected(($filters['status']??'')==='approved')>Disetujui</option>
            <option value="rejected"  @selected(($filters['status']??'')==='rejected')>Ditolak</option>
        </select>
        <select name="jenis" class="tb-select" onchange="this.form.submit()" style="width:160px">
            <option value="">Semua Jenis</option>
            <option value="lock_baseline"   @selected(($filters['jenis']??'')==='lock_baseline')>Lock Baseline</option>
            <option value="restore_version" @selected(($filters['jenis']??'')==='restore_version')>Restore Version</option>
            <option value="update_rab"      @selected(($filters['jenis']??'')==='update_rab')>Update RAB</option>
            <option value="termin"          @selected(($filters['jenis']??'')==='termin')>Termin</option>
        </select>
        @if(!empty($filters['status']) || !empty($filters['jenis']))
        <a href="{{ route('approvals.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    {{-- Approval List --}}
    <div class="table-card">
        @if($approvals->isEmpty())
        <div class="empty-state" style="padding:48px 0">
            <div class="empty-icon">{{ $isStaff ? '📋' : '✅' }}</div>
            <div class="empty-title">
                {{ $isStaff ? 'Belum ada approval yang Anda ajukan' : 'Tidak ada approval ditemukan' }}
            </div>
            <div class="empty-desc">
                {{ $isStaff
                    ? 'Anda bisa mengajukan approval dari halaman detail proyek.'
                    : 'Semua beres! Tidak ada approval yang perlu ditindaklanjuti.' }}
            </div>
        </div>
        @else
        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Judul & Proyek</th>
                        <th>Jenis</th>
                        @if(!$isStaff)<th>Pengaju</th>@endif
                        <th>Status</th>
                        <th>Waktu</th>
                        <th style="text-align:center">
                            {{ $isStaff ? 'Catatan Reviewer' : 'Aksi' }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($approvals as $approval)
                    <tr>
                        <td>
                            <div style="font-weight:600">{{ $approval->judul }}</div>
                            <div style="font-size:11px;color:var(--tx3)">
                                {{ $approval->project?->kode_proyek }} · {{ $approval->project?->nama_proyek }}
                            </div>
                            @if($approval->deskripsi)
                            <div style="font-size:11px;color:var(--tx4);margin-top:2px">
                                {{ Str::limit($approval->deskripsi, 60) }}
                            </div>
                            @endif
                        </td>
                        <td>
                            <span style="font-size:11px;background:var(--bg2);border:1px solid var(--border);
                                padding:2px 7px;border-radius:4px;font-family:var(--ff-mono)">
                                {{ $approval->jenis }}
                            </span>
                        </td>
                        @if(!$isStaff)
                        <td style="font-size:12.5px">{{ $approval->requester?->name }}</td>
                        @endif
                        <td>
                            <span class="status-pill {{ $approval->status_class }}">
                                {{ $approval->status_label }}
                            </span>
                            @if($approval->status === 'pending')
                            <div style="font-size:10px;color:var(--amber);margin-top:2px">
                                ⏱ {{ $approval->waiting_duration }}
                            </div>
                            @endif
                        </td>
                        <td style="font-size:11px;color:var(--tx3)">
                            {{ $approval->created_at->format('d M Y H:i') }}
                            @if($approval->reviewed_at)
                            <div style="color:var(--tx4)">
                                Review: {{ $approval->reviewed_at->format('d M H:i') }}
                            </div>
                            @endif
                        </td>
                        <td style="text-align:center">
                            @if($isStaff)
                                {{-- Staff: tampilkan catatan reviewer jika ada --}}
                                @if($approval->catatan_reviewer)
                                <div style="font-size:11px;color:var(--tx2);max-width:180px;text-align:left;
                                            padding:6px 8px;background:var(--bg2);border-radius:6px;border:1px solid var(--border)">
                                    {{ Str::limit($approval->catatan_reviewer, 80) }}
                                </div>
                                @elseif($approval->status === 'pending')
                                <span style="font-size:11px;color:var(--amber)">Menunggu review…</span>
                                @else
                                <span style="color:var(--tx4);font-size:11px">—</span>
                                @endif
                            @else
                                {{-- Admin & Manager: tombol approve/reject --}}
                                @if($approval->status === 'pending' && auth()->user()->can('review', $approval))
                                <div style="display:flex;gap:4px;justify-content:center">
                                    <button class="btn btn-ghost" style="font-size:11px;padding:4px 8px;color:var(--green)"
                                        onclick="ApprovalMgr.openApprove({{ $approval->id }}, '{{ addslashes($approval->judul) }}')">
                                        ✅ Setuju
                                    </button>
                                    <button class="btn btn-ghost" style="font-size:11px;padding:4px 8px;color:var(--red)"
                                        onclick="ApprovalMgr.openReject({{ $approval->id }}, '{{ addslashes($approval->judul) }}')">
                                        ❌ Tolak
                                    </button>
                                </div>
                                @elseif($approval->catatan_reviewer)
                                <div style="font-size:10.5px;color:var(--tx3);max-width:160px;text-align:left">
                                    {{ Str::limit($approval->catatan_reviewer, 50) }}
                                </div>
                                @else
                                <span style="color:var(--tx4);font-size:11px">—</span>
                                @endif
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($approvals->hasPages())
        <div style="padding:12px 14px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;gap:4px">
            @if(!$approvals->onFirstPage())
            <a href="{{ $approvals->previousPageUrl() }}" class="btn btn-ghost" style="font-size:12px;padding:5px 10px">← Prev</a>
            @endif
            @if($approvals->hasMorePages())
            <a href="{{ $approvals->nextPageUrl() }}" class="btn btn-ghost" style="font-size:12px;padding:5px 10px">Next →</a>
            @endif
        </div>
        @endif
        @endif
    </div>
</div>

{{-- Modal: Approve (admin & manager only) --}}
@if(!$isStaff)
<div class="modal-overlay" id="modal-approve" role="dialog" aria-modal="true">
    <div class="modal" style="max-width:420px">
        <div class="modal-hd">
            <div class="modal-title">Setujui Approval</div>
            <button class="modal-close" onclick="closeModalById('modal-approve')">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <div style="font-size:13px;color:var(--tx2);margin-bottom:12px" id="approveTitle"></div>
            <input type="hidden" id="approveId">
            <div class="form-group">
                <label class="form-label">Catatan (opsional)</label>
                <textarea class="form-input" id="approveCatatan" rows="2"
                    placeholder="Catatan persetujuan..."></textarea>
            </div>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;padding:14px 20px;border-top:1px solid var(--border)">
            <button class="btn btn-ghost" onclick="closeModalById('modal-approve')">Batal</button>
            <button class="btn btn-primary" style="background:var(--green);border-color:var(--green)"
                onclick="ApprovalMgr.submitApprove()">✅ Setujui</button>
        </div>
    </div>
</div>

{{-- Modal: Reject --}}
<div class="modal-overlay" id="modal-reject" role="dialog" aria-modal="true">
    <div class="modal" style="max-width:420px">
        <div class="modal-hd">
            <div class="modal-title">Tolak Approval</div>
            <button class="modal-close" onclick="closeModalById('modal-reject')">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <div style="font-size:13px;color:var(--tx2);margin-bottom:12px" id="rejectTitle"></div>
            <input type="hidden" id="rejectId">
            <div class="form-group">
                <label class="form-label">Alasan Penolakan <span style="color:var(--red)">*</span></label>
                <textarea class="form-input" id="rejectCatatan" rows="3"
                    placeholder="Jelaskan alasan penolakan..."></textarea>
            </div>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;padding:14px 20px;border-top:1px solid var(--border)">
            <button class="btn btn-ghost" onclick="closeModalById('modal-reject')">Batal</button>
            <button class="btn btn-primary" style="background:var(--red);border-color:var(--red)"
                onclick="ApprovalMgr.submitReject()">❌ Tolak</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
const ApprovalMgr = (function () {
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    async function api(method, url, data) {
        const res = await fetch(url, {
            method,
            headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN':CSRF, 'Accept':'application/json' },
            body: data ? JSON.stringify(data) : undefined,
        });
        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Server error');
        return json;
    }

    function openApprove(id, judul) {
        document.getElementById('approveId').value = id;
        document.getElementById('approveTitle').textContent = `Setujui: "${judul}"`;
        document.getElementById('approveCatatan').value = '';
        openModal('approve');
    }

    async function submitApprove() {
        const id = document.getElementById('approveId').value;
        const catatan = document.getElementById('approveCatatan').value;
        try {
            const res = await api('POST', `/approvals/${id}/approve`, { catatan });
            if (typeof toast === 'function') toast(res.message, 'green');
            setTimeout(() => location.reload(), 1000);
        } catch(e) {
            if (typeof toast === 'function') toast(e.message, 'red');
        }
    }

    function openReject(id, judul) {
        document.getElementById('rejectId').value = id;
        document.getElementById('rejectTitle').textContent = `Tolak: "${judul}"`;
        document.getElementById('rejectCatatan').value = '';
        openModal('reject');
    }

    async function submitReject() {
        const id = document.getElementById('rejectId').value;
        const catatan = document.getElementById('rejectCatatan').value.trim();
        if (!catatan) { if (typeof toast === 'function') toast('Alasan penolakan wajib diisi', 'red'); return; }
        try {
            const res = await api('POST', `/approvals/${id}/reject`, { catatan });
            if (typeof toast === 'function') toast(res.message, 'green');
            setTimeout(() => location.reload(), 1000);
        } catch(e) {
            if (typeof toast === 'function') toast(e.message, 'red');
        }
    }

    return { openApprove, submitApprove, openReject, submitReject };
}());
</script>
@endpush
@endif

@endsection