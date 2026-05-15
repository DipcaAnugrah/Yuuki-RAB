@props(['count' => 0, 'href' => null])

@if($count > 0)
<div style="display:flex;align-items:center;gap:10px;padding:10px 14px;
    background:rgba(230,126,34,.07);border:1px solid rgba(230,126,34,.2);
    border-radius:8px;cursor:pointer"
    @if($href) onclick="location.href='{{ $href }}'" @endif>
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
        stroke="var(--amber)" stroke-width="2">
        <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
    </svg>
    <div style="flex:1">
        <div style="font-size:13px;font-weight:600;color:var(--amber)">
            {{ $count }} Approval Menunggu Tindakan
        </div>
        <div style="font-size:11px;color:var(--tx3)">
            Klik untuk memproses
        </div>
    </div>
    <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
        stroke="var(--tx3)" stroke-width="2">
        <polyline points="9 18 15 12 9 6"/>
    </svg>
</div>
@endif
