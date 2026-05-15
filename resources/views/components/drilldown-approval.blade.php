{{-- components/drilldown-approval.blade.php --}}
<div class="dd-topbar">
    <div style="font-weight:700;font-size:14px;font-family:var(--ff-head)">Approval & Notifikasi</div>
    <button class="tb-btn icon" onclick="closeDrilldown()" aria-label="Tutup panel">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="18" y1="6" x2="6" y2="18" /><line x1="6" y1="6" x2="18" y2="18" />
        </svg>
    </button>
</div>
<div id="ddContent" style="padding:16px;font-size:13px;color:var(--tx2)">
    {{-- Diisi oleh JS openDrilldown() --}}
    <div style="text-align:center;padding:40px 0;color:var(--tx4)">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
            style="opacity:.4;margin-bottom:8px">
            <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 01-3.46 0"/>
        </svg>
        <div>Memuat data...</div>
    </div>
</div>
