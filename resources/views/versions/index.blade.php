@extends('layouts.app')
@section('title', 'Riwayat Revisi RAB — ' . $project->nama_proyek)

@section('content')
<div class="page active" id="page-versions">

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
        <span style="color:var(--tx)">Riwayat Revisi RAB</span>
    </div>

    {{-- Header --}}
    <div class="page-hd">
        <div class="page-hd-left">
            <div class="page-title">Riwayat Revisi RAB</div>
            <div class="page-desc">{{ $project->kode_proyek }} · {{ $versions->count() }} versi tersimpan</div>
        </div>
        <div class="page-hd-cta">
            @can('update', $project)
            @if($active?->is_locked)
            <button class="btn-cta-primary" onclick="VersionMgr.openNewRevision()">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Buat Revisi Baru
            </button>
            @else
            <button class="btn-cta-secondary" onclick="VersionMgr.lockActive()" id="btnLockActive"
                {{ $active ? '' : 'disabled' }}>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
                </svg>
                Kunci Baseline
            </button>
            @endif
            @endcan

            @if($versions->count() >= 2)
            <button class="btn-cta-secondary" onclick="VersionMgr.openCompare()">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/>
                    <line x1="6" y1="20" x2="6" y2="14"/>
                </svg>
                Compare
            </button>
            @endif
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 320px;gap:14px">

        {{-- Version Timeline --}}
        <div>
            @forelse($versions as $version)
            @php
            $isActive = $version->is_active;
            $isLocked = $version->is_locked;
            @endphp
            <div class="table-card" style="margin-bottom:12px;border-left:3px solid {{ $isActive ? 'var(--brand)' : ($isLocked ? 'var(--amber)' : 'var(--border)') }}">
                <div style="padding:14px 18px">

                    {{-- Version Header --}}
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
                        <div style="font-family:var(--ff-mono);font-size:16px;font-weight:700;color:var(--tx)">
                            {{ $version->version_number }}
                        </div>
                        <span class="status-pill {{ $version->status_class }}">{{ $version->status_label }}</span>
                        @if($isActive && !$isLocked)
                        <span style="font-size:10px;background:rgba(46,125,82,.1);color:var(--green);border:1px solid rgba(46,125,82,.2);padding:2px 8px;border-radius:4px;font-weight:700">
                            ✏️ Dapat Diedit
                        </span>
                        @endif
                    </div>

                    {{-- Meta --}}
                    <div style="font-size:12.5px;color:var(--tx2);margin-bottom:8px">
                        {{ $version->catatan_revisi }}
                    </div>

                    <div style="display:flex;gap:16px;font-size:11px;color:var(--tx3)">
                        <span>👤 {{ $version->creator?->name ?? '—' }}</span>
                        <span>📅 {{ $version->tanggal_revisi->format('d M Y H:i') }}</span>
                        @if($isLocked)
                        <span>🔒 Dikunci: {{ $version->locked_at?->format('d M Y H:i') }}
                            oleh {{ $version->locker?->name }}</span>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div style="display:flex;gap:6px;margin-top:12px;padding-top:10px;border-top:1px solid var(--border)">
                        <a href="{{ route('boq.index', ['project' => $project, 'version' => $version->id]) }}"
                           class="btn btn-ghost" style="font-size:11px;padding:4px 10px;text-decoration:none">
                            📋 Lihat BOQ
                        </a>

                        @if($versions->count() >= 2)
                        <button class="btn btn-ghost" style="font-size:11px;padding:4px 10px"
                            onclick="VersionMgr.quickCompare({{ $version->id }}, '{{ $version->version_number }}')">
                            🔍 Compare
                        </button>
                        @endif

                        @if(!$isActive && !$isLocked)
                        @can('update', $project)
                        <button class="btn btn-ghost" style="font-size:11px;padding:4px 10px;color:var(--blue)"
                            onclick="VersionMgr.openRestore({{ $version->id }}, '{{ $version->version_number }}')">
                            ↩️ Restore
                        </button>
                        @endcan
                        @endif

                        @if($isActive && !$isLocked)
                        @can('update', $project)
                        <button class="btn btn-ghost" style="font-size:11px;padding:4px 10px;color:var(--amber)"
                            onclick="VersionMgr.lockVersion({{ $version->id }}, '{{ $version->version_number }}')">
                            🔒 Kunci
                        </button>
                        @endcan
                        @endif

                        @if($isLocked)
                        @can('delete', $project)
                        <button class="btn btn-ghost" style="font-size:11px;padding:4px 10px;color:var(--tx4)"
                            onclick="VersionMgr.unlockVersion({{ $version->id }}, '{{ $version->version_number }}')">
                            🔓 Buka Kunci (Admin)
                        </button>
                        @endcan
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="table-card">
                <div class="empty-state" style="padding:48px 0">
                    <div class="empty-icon">📋</div>
                    <div class="empty-title">Belum ada versi RAB</div>
                    <div class="empty-desc">Versi pertama (v1.0) akan dibuat otomatis saat BOQ ditambahkan</div>
                </div>
            </div>
            @endforelse
        </div>

        {{-- Sidebar: Recent Activity --}}
        <div>
            <div class="table-card" style="padding:14px 16px">
                <div style="font-size:12px;font-weight:700;color:var(--tx3);text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px">
                    Aktivitas Terbaru
                </div>
                <div style="display:flex;flex-direction:column;gap:10px">
                    @forelse($activity as $log)
                    <div style="display:flex;gap:10px;align-items:flex-start">
                        <div style="width:24px;height:24px;border-radius:50%;background:var(--bg2);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:11px">
                            {{ $log->icon }}
                        </div>
                        <div style="flex:1;min-width:0">
                            <div style="font-size:12px;color:var(--tx);line-height:1.4">{{ $log->deskripsi }}</div>
                            <div style="font-size:10.5px;color:var(--tx4);margin-top:2px">
                                {{ $log->user?->name ?? 'System' }} · {{ $log->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                    @empty
                    <div style="color:var(--tx4);font-size:12px;text-align:center;padding:16px 0">
                        Belum ada aktivitas
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Modal: Buat Revisi Baru --}}
<div class="modal-overlay" id="modal-newRevision" role="dialog" aria-modal="true">
    <div class="modal" style="max-width:480px">
        <div class="modal-hd">
            <div class="modal-title">Buat Revisi Baru</div>
            <button class="modal-close" onclick="closeModalById('modal-newRevision')">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <div style="padding:10px 14px;background:rgba(31,97,141,.07);border:1px solid rgba(31,97,141,.2);border-radius:8px;margin-bottom:14px;font-size:12.5px;color:#1F618D">
                Seluruh data BOQ versi aktif akan di-clone ke versi baru. Versi lama tetap tersimpan dan tidak akan dihapus.
            </div>
            <div class="form-group">
                <label class="form-label">Catatan Revisi <span style="color:var(--red)">*</span></label>
                <textarea class="form-input" id="revisiCatatan" rows="3"
                    placeholder="cth. Penambahan item pekerjaan ME dan revisi harga material"></textarea>
            </div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px">
                    <input type="checkbox" id="majorBump" style="accent-color:var(--brand)">
                    <span>Major version bump (v2.0 bukan v1.x)</span>
                </label>
            </div>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;padding:14px 20px;border-top:1px solid var(--border)">
            <button class="btn btn-ghost" onclick="closeModalById('modal-newRevision')">Batal</button>
            <button class="btn btn-primary" onclick="VersionMgr.submitRevision()">Buat Revisi</button>
        </div>
    </div>
</div>

{{-- Modal: Restore Version --}}
<div class="modal-overlay" id="modal-restore" role="dialog" aria-modal="true">
    <div class="modal" style="max-width:440px">
        <div class="modal-hd">
            <div class="modal-title">Restore Versi <span id="restoreVersionNum"></span></div>
            <button class="modal-close" onclick="closeModalById('modal-restore')">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <div style="padding:10px 14px;background:rgba(192,57,43,.07);border:1px solid rgba(192,57,43,.2);border-radius:8px;margin-bottom:14px;font-size:12.5px;color:var(--red)">
                ⚠️ Restore akan membuat versi baru yang identik dengan versi ini. Versi aktif saat ini akan diarsipkan.
            </div>
            <input type="hidden" id="restoreVersionId">
            <div class="form-group">
                <label class="form-label">Alasan Restore <span style="color:var(--red)">*</span></label>
                <textarea class="form-input" id="restoreCatatan" rows="3"
                    placeholder="cth. Kembali ke versi sebelum perubahan scope major"></textarea>
            </div>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;padding:14px 20px;border-top:1px solid var(--border)">
            <button class="btn btn-ghost" onclick="closeModalById('modal-restore')">Batal</button>
            <button class="btn btn-primary" style="background:var(--amber);border-color:var(--amber)"
                onclick="VersionMgr.submitRestore()">↩️ Restore Versi Ini</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
const VersionMgr = (function () {
    const CSRF       = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    const PROJECT_ID = {{ $project->id }};
    const ACTIVE_ID  = {{ $active?->id ?? 'null' }};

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

    function toast(msg, type) {
        if (typeof window.toast === 'function') window.toast(msg, type);
        else alert(msg);
    }

    // ── New Revision ──────────────────────────────────
    function openNewRevision() {
        document.getElementById('revisiCatatan').value = '';
        document.getElementById('majorBump').checked   = false;
        openModal('newRevision');
    }

    async function submitRevision() {
        const catatan = document.getElementById('revisiCatatan').value.trim();
        const major   = document.getElementById('majorBump').checked;
        if (!catatan) { toast('Catatan revisi wajib diisi', 'red'); return; }
        try {
            const res = await api('POST', `/projects/${PROJECT_ID}/versions`, {
                catatan_revisi: catatan, major_bump: major
            });
            toast(res.message, 'green');
            setTimeout(() => location.reload(), 1200);
        } catch(e) { toast(e.message, 'red'); }
    }

    // ── Lock / Unlock ─────────────────────────────────
    async function lockActive() {
        if (!ACTIVE_ID) { toast('Tidak ada versi aktif', 'red'); return; }
        lockVersion(ACTIVE_ID, '{{ $active?->version_number }}');
    }

    async function lockVersion(id, num) {
        if (!confirm(`Kunci baseline ${num}? Setelah dikunci, edit hanya bisa via revisi baru.`)) return;
        try {
            const res = await api('POST', `/projects/${PROJECT_ID}/versions/${id}/lock`);
            toast(res.message, 'green');
            setTimeout(() => location.reload(), 1000);
        } catch(e) { toast(e.message, 'red'); }
    }

    async function unlockVersion(id, num) {
        if (!confirm(`Buka kunci ${num}? (Admin only)`)) return;
        try {
            const res = await api('POST', `/projects/${PROJECT_ID}/versions/${id}/unlock`);
            toast(res.message, 'green');
            setTimeout(() => location.reload(), 1000);
        } catch(e) { toast(e.message, 'red'); }
    }

    // ── Restore ───────────────────────────────────────
    function openRestore(id, num) {
        document.getElementById('restoreVersionId').value = id;
        document.getElementById('restoreVersionNum').textContent = num;
        document.getElementById('restoreCatatan').value = '';
        openModal('restore');
    }

    async function submitRestore() {
        const id      = document.getElementById('restoreVersionId').value;
        const catatan = document.getElementById('restoreCatatan').value.trim();
        if (!catatan) { toast('Alasan restore wajib diisi', 'red'); return; }
        try {
            const res = await api('POST', `/projects/${PROJECT_ID}/versions/${id}/restore`, { catatan });
            toast(res.message, 'green');
            if (res.redirect) setTimeout(() => location.href = res.redirect, 1200);
        } catch(e) { toast(e.message, 'red'); }
    }

    // ── Compare ───────────────────────────────────────
    function openCompare() {
        // Redirect ke halaman compare dengan versi terbaru vs sebelumnya
        const versions = @json($versions->pluck('id'));
        if (versions.length < 2) { toast('Butuh minimal 2 versi untuk compare', 'red'); return; }
        location.href = `/projects/${PROJECT_ID}/versions/compare?a=${versions[1]}&b=${versions[0]}`;
    }

    function quickCompare(id, num) {
        if (!ACTIVE_ID || id === ACTIVE_ID) { toast('Pilih dua versi yang berbeda', 'red'); return; }
        location.href = `/projects/${PROJECT_ID}/versions/compare?a=${id}&b=${ACTIVE_ID}`;
    }

    return { openNewRevision, submitRevision, lockActive, lockVersion,
             unlockVersion, openRestore, submitRestore, openCompare, quickCompare };
}());
</script>
@endpush
@endsection
