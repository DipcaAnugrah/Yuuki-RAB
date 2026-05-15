@props([
    'logs'  => collect(),
    'title' => 'Aktivitas Terbaru',
    'limit' => 10,
    'compact' => false,
])

<div class="table-card" style="{{ $compact ? 'padding:12px 14px' : 'padding:14px 16px' }}">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
        <div style="font-size:{{ $compact ? '11' : '12' }}px;font-weight:700;color:var(--tx3);
            text-transform:uppercase;letter-spacing:.5px">
            {{ $title }}
        </div>
        {{ $slot }}
    </div>

    @forelse($logs->take($limit) as $log)
    <div style="display:flex;gap:10px;align-items:flex-start;
        {{ !$loop->last ? 'padding-bottom:10px;margin-bottom:10px;border-bottom:1px solid var(--border)' : '' }}">

        {{-- Icon dot --}}
        <div style="width:28px;height:28px;border-radius:50%;background:var(--bg2);
            border:1px solid var(--border);display:flex;align-items:center;
            justify-content:center;flex-shrink:0;font-size:{{ $compact ? '11' : '12' }}px">
            {{ $log->icon }}
        </div>

        <div style="flex:1;min-width:0">
            <div style="font-size:{{ $compact ? '11.5' : '12.5' }}px;color:var(--tx);line-height:1.4">
                {{ $log->deskripsi }}
            </div>
            <div style="font-size:10.5px;color:var(--tx4);margin-top:2px;display:flex;gap:8px;flex-wrap:wrap">
                <span>{{ $log->user?->name ?? 'System' }}</span>
                @if(!$compact && $log->project)
                <span>{{ $log->project->kode_proyek }}</span>
                @endif
                <span>{{ $log->created_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:20px 0;color:var(--tx4);font-size:12px">
        Belum ada aktivitas
    </div>
    @endforelse
</div>
