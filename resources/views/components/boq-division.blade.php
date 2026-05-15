@props(['division', 'project'])

@php
$canEdit = auth()->user()->can('update', $project);
$items   = $division->items;
$totalSub  = $items->sum('subtotal');
$totalReal = $items->sum('realisasi');
$over = $totalReal > $totalSub && $totalSub > 0;
@endphp

<div class="table-card" style="margin-bottom:14px" data-div-id="{{ $division->id }}">

    {{-- Division Header --}}
    <div style="display:flex;align-items:center;gap:8px;padding:10px 14px;background:var(--bg2);border-bottom:1px solid var(--border)">
        <svg class="boq-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2.5"
            style="transform:rotate(90deg);transition:transform .2s;cursor:pointer;flex-shrink:0"
            onclick="this.style.transform=this.style.transform.includes('90')?'rotate(0deg)':'rotate(90deg)';
                     this.closest('.table-card').querySelector('.boq-div-body').style.display=
                     this.style.transform.includes('0deg')?'none':''">
            <polyline points="9 18 15 12 9 6"/>
        </svg>

        <span class="boq-divisi" style="flex:1;font-weight:700;font-size:13px">
            {{ $division->nama_divisi }}
        </span>

        {{-- Division totals --}}
        <span style="font-size:11px;color:var(--tx3);font-family:var(--ff-mono);margin-right:8px">
            RAB: <strong style="color:var(--tx)">Rp {{ number_format($totalSub/1e6, 1) }}M</strong>
            @if($totalReal > 0)
            · Real:
            <strong style="{{ $over ? 'color:var(--red)' : 'color:var(--green)' }}">
                Rp {{ number_format($totalReal/1e6, 1) }}M
            </strong>
            @endif
        </span>

        @if($canEdit)
        <button class="boq-action-btn"
            onclick="BOQ.editDivision({{ $division->id }}, '{{ addslashes($division->nama_divisi) }}')">
            Edit
        </button>
        <button class="boq-action-btn"
            onclick="BOQ.addItem({{ $division->id }})">
            + Item
        </button>
        <button class="boq-action-btn del"
            onclick="BOQ.deleteDivision({{ $division->id }}, '{{ addslashes($division->nama_divisi) }}')">
            Hapus
        </button>
        @endif
    </div>

    {{-- Items Table --}}
    <div class="boq-div-body" style="overflow-x:auto">
        <table style="min-width:700px">
            <thead>
                <tr>
                    <th style="width:50px;text-align:center">No</th>
                    <th>Uraian Pekerjaan</th>
                    <th style="text-align:right;width:80px">Vol</th>
                    <th style="width:55px">Sat</th>
                    <th style="text-align:right;width:140px">Harga Satuan</th>
                    <th style="text-align:right;width:140px">Sub Total</th>
                    <th style="text-align:right;width:130px">Realisasi</th>
                    @if($canEdit)
                    <th style="width:80px;text-align:center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody id="divBody-{{ $division->id }}">
                @forelse($items as $item)
                @php $itemOver = $item->realisasi > $item->subtotal && $item->subtotal > 0; @endphp
                <tr data-item-id="{{ $item->id }}">
                    <td style="text-align:center;font-family:var(--ff-mono);font-size:11px;color:var(--tx3)">
                        {{ $item->kode_item ?? '' }}
                    </td>
                    <td>
                        <div style="font-weight:500;color:var(--tx)">{{ $item->nama_item }}</div>
                        @if($item->keterangan)
                        <div style="font-size:10.5px;color:var(--tx3);margin-top:1px">
                            {{ $item->keterangan }}
                        </div>
                        @endif
                    </td>
                    <td style="text-align:right;font-family:var(--ff-mono);font-size:12px">
                        {{ number_format($item->volume, 2, ',', '.') }}
                    </td>
                    <td style="font-size:12px;color:var(--tx3)">{{ $item->satuan }}</td>
                    <td style="text-align:right;font-family:var(--ff-mono);font-size:12px">
                        Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                    </td>
                    <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;font-weight:600">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </td>
                    <td style="text-align:right;font-family:var(--ff-mono);font-size:12px;
                               color:{{ $itemOver ? 'var(--red)' : ($item->realisasi > 0 ? 'var(--green)' : 'var(--tx3)') }}">
                        {{ $item->realisasi > 0 ? 'Rp ' . number_format($item->realisasi, 0, ',', '.') : '—' }}
                    </td>
                    @if($canEdit)
                    <td style="text-align:center">
                        <div style="display:flex;gap:3px;justify-content:center">
                            <button class="boq-action-btn"
                                onclick="BOQ.editItem({{ json_encode([
                                    'id'          => $item->id,
                                    'division_id' => $item->division_id,
                                    'kode_item'   => $item->kode_item,
                                    'nama_item'   => $item->nama_item,
                                    'volume'      => (float)$item->volume,
                                    'satuan'      => $item->satuan,
                                    'harga_satuan'=> (float)$item->harga_satuan,
                                    'subtotal'    => (float)$item->subtotal,
                                    'realisasi'   => (float)$item->realisasi,
                                    'keterangan'  => $item->keterangan,
                                ]) }})">
                                Edit
                            </button>
                            <button class="boq-action-btn del"
                                onclick="BOQ.deleteItem({{ $item->id }})">
                                ✕
                            </button>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr id="emptyRow-{{ $division->id }}">
                    <td colspan="{{ $canEdit ? 8 : 7 }}"
                        style="text-align:center;padding:20px;color:var(--tx4);font-size:12px">
                        Belum ada item.
                        @if($canEdit)
                        <button class="boq-action-btn" style="margin-left:8px"
                            onclick="BOQ.addItem({{ $division->id }})">+ Tambah Item</button>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Division Footer: subtotal row --}}
    @if($items->count() > 0)
    <div style="display:flex;justify-content:flex-end;padding:8px 14px;
                border-top:1px solid var(--border);gap:20px;font-size:12px">
        <span style="color:var(--tx3)">Subtotal RAB:</span>
        <span style="font-family:var(--ff-mono);font-weight:700;color:var(--tx)">
            Rp {{ number_format($totalSub, 0, ',', '.') }}
        </span>
        @if($totalReal > 0)
        <span style="color:var(--tx3)">Realisasi:</span>
        <span style="font-family:var(--ff-mono);font-weight:700;
                     color:{{ $over ? 'var(--red)' : 'var(--green)' }}">
            Rp {{ number_format($totalReal, 0, ',', '.') }}
        </span>
        @endif
    </div>
    @endif

</div>
