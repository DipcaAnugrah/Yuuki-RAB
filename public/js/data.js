/* KonstruksiPro v6 — Data Source (proyek, BOQ, approval, audit) */
/* Depends on: — */

    // ═══════════════════════════════════════════════
    //  DATA SOURCE
    // ═══════════════════════════════════════════════
    const SRC = Object.freeze({
      projects: [
        { id: 1, name: 'Expansion Factory II', pm: 'Roni Firmansyah', tipe: 'Sipil & Struktur', status: 'progress', prog: 78, kontrak: 12.0, real: 9.2, startPct: 0, ganttW: 85, ganttC: '#1F618D', lokasi: 'Karawang Industrial Estate', client: 'PT Astra Otoparts', durasi: 211, mulai: 'Feb 2025', selesai: 'Sep 2025', retensiPct: 5 },
        { id: 2, name: 'Gedung TGK Unilever', pm: 'Roni Firmansyah', tipe: 'Bangunan Gedung', status: 'progress', prog: 55, kontrak: 10.8, real: 8.1, startPct: 5, ganttW: 75, ganttC: '#7C5630', lokasi: 'BSD City, Tangerang', client: 'PT Unilever Indonesia', durasi: 180, mulai: 'Mar 2025', selesai: 'Sep 2025', retensiPct: 5 },
        { id: 3, name: 'Jl. Hashmicro Office', pm: 'Dian Kusuma', tipe: 'Interior & Finishing', status: 'progress', prog: 88, kontrak: 8.9, real: 9.4, startPct: 15, ganttW: 60, ganttC: '#C0392B', lokasi: 'Sudirman, Jakarta Pusat', client: 'PT HashMicro Solutions', durasi: 150, mulai: 'Jan 2025', selesai: 'Jun 2025', retensiPct: 5 },
        { id: 4, name: 'Interior Restaurant', pm: 'Agus Pranoto', tipe: 'Interior', status: 'progress', prog: 92, kontrak: 9.7, real: 7.1, startPct: 20, ganttW: 40, ganttC: '#2E7D52', lokasi: 'SCBD, Jakarta Selatan', client: 'PT Sriboga Raturaya', durasi: 90, mulai: 'Apr 2025', selesai: 'Jul 2025', retensiPct: 5 },
        { id: 5, name: 'Nehemia Wall', pm: 'Agus Pranoto', tipe: 'Pekerjaan Khusus', status: 'planning', prog: 12, kontrak: 19.2, real: 0.8, startPct: 30, ganttW: 70, ganttC: '#9B6D3E', lokasi: 'Sentul, Bogor', client: 'PT Nehemia Jaya Perkasa', durasi: 120, mulai: 'Mei 2025', selesai: 'Sep 2025', retensiPct: 5 },
        { id: 6, name: 'Kantor PT Blank', pm: 'Farhan Maulana', tipe: 'Renovasi Gedung', status: 'done', prog: 100, kontrak: 9.2, real: 6.4, startPct: 0, ganttW: 30, ganttC: '#999', lokasi: 'Fatmawati, Jakarta Selatan', client: 'PT Blank Space Indonesia', durasi: 60, mulai: 'Jan 2025', selesai: 'Mar 2025', retensiPct: 5 },
        { id: 7, name: 'Villa Sentul Premium', pm: 'Dian Kusuma', tipe: 'Bangunan Hunian', status: 'progress', prog: 45, kontrak: 15.3, real: 6.2, startPct: 10, ganttW: 60, ganttC: '#1F618D', lokasi: 'Sentul City, Bogor', client: 'PT Sentul City Tbk', durasi: 200, mulai: 'Feb 2025', selesai: 'Sep 2025', retensiPct: 5 },
        { id: 8, name: 'Gudang Logistik BSD', pm: 'Roni Firmansyah', tipe: 'Bangunan Industri', status: 'hold', prog: 30, kontrak: 7.8, real: 2.1, startPct: 5, ganttW: 30, ganttC: '#aaa', lokasi: 'BSD, Tangerang Selatan', client: 'PT Lazada Logistics', durasi: 95, mulai: 'Mar 2025', selesai: 'Jun 2025', retensiPct: 5 },
      ],
      approvals: [
        { id: 0, type: 'amber', title: 'Budget Change Request — Expansion Factory II', meta: 'Roni Firmansyah · 2 jam lalu · Rp 850 juta (penambahan material baja)', priority: 'high', dismissed: false },
        { id: 1, type: 'red', title: 'Purchase Request — Material Baja Ringan WF400', meta: 'Dian Kusuma · 4 jam lalu · Rp 320 juta · Supplier: PT Steel Prima', priority: 'high', dismissed: false },
        { id: 2, type: 'blue', title: 'Perpanjangan Waktu — Nehemia Wall +30 Hari', meta: 'Agus Pranoto · Kemarin · Alasan: Cuaca buruk', priority: 'medium', dismissed: false },
        { id: 3, type: 'amber', title: 'Revisi RAB v3 — Interior Restaurant', meta: 'Dian Kusuma · Kemarin · Rp 120 juta penyesuaian material', priority: 'medium', dismissed: false },
        { id: 4, type: 'green', title: 'Completion Sign-off — Kantor PT Blank', meta: 'Farhan Maulana · 2 hari lalu · Siap serah terima', priority: 'low', dismissed: false },
      ],
      rab: {
        1: [
          {
            divisi: 'A. PEKERJAAN PERSIAPAN', items: [
              { no: 'A.1', uraian: 'Mobilisasi & demobilisasi alat', sub: 'Termasuk crane, excavator', vol: 1, sat: 'Ls', hsat: 85000000, real: 82000000 },
              { no: 'A.2', uraian: 'Pembersihan & pengukuran lahan', sub: 'Setting out & marking', vol: 2500, sat: 'm²', hsat: 15000, real: 36500000 },
              { no: 'A.3', uraian: 'Pagar proyek sementara', sub: 'Seng gelombang + rangka besi', vol: 280, sat: 'm\'', hsat: 220000, real: 59800000 },
              { no: 'A.4', uraian: 'Direksi keet & gudang material', sub: 'Semi permanen, 6x8m', vol: 1, sat: 'Ls', hsat: 35000000, real: 34200000 },
            ]
          },
          {
            divisi: 'B. PEKERJAAN TANAH & PONDASI', items: [
              { no: 'B.1', uraian: 'Galian tanah pondasi pile cap', sub: 'Kedalaman 1.5m avg', vol: 850, sat: 'm³', hsat: 65000, real: 54250000 },
              { no: 'B.2', uraian: 'Pemancangan tiang bor pile Ø600', sub: 'Kedalaman 18m', vol: 48, sat: 'titik', hsat: 7500000, real: 372500000 },
              { no: 'B.3', uraian: 'Urugan pasir bawah lantai t=10cm', sub: 'Pasir urug dipadatkan', vol: 1200, sat: 'm³', hsat: 185000, real: 218750000 },
              { no: 'B.4', uraian: 'Pile cap beton mutu K-300', sub: 'Dimensi 2x2x1m', vol: 96, sat: 'm³', hsat: 1850000, real: 179200000 },
            ]
          },
          {
            divisi: 'C. PEKERJAAN STRUKTUR', items: [
              { no: 'C.1', uraian: 'Kolom beton bertulang K-350', sub: '40x40cm, tinggi 5m', vol: 240, sat: 'm³', hsat: 2850000, real: 683200000 },
              { no: 'C.2', uraian: 'Balok induk & anak K-300', sub: '30x60cm & 20x40cm', vol: 320, sat: 'm³', hsat: 2650000, real: 844200000 },
              { no: 'C.3', uraian: 'Pelat lantai K-300 t=12cm', sub: 'Termasuk wiremesh M8', vol: 2800, sat: 'm²', hsat: 485000, real: 1359800000 },
              { no: 'C.4', uraian: 'Tangga beton bertulang', sub: '2 unit, per lantai', vol: 2, sat: 'unit', hsat: 85000000, real: 168500000 },
            ]
          },
          {
            divisi: 'D. PEKERJAAN ARSITEKTUR', items: [
              { no: 'D.1', uraian: 'Dinding bata merah t=15cm', sub: 'Termasuk plester & aci', vol: 3200, sat: 'm²', hsat: 285000, real: 914400000 },
              { no: 'D.2', uraian: 'Kusen aluminium + pintu/jendela', sub: 'Sistem 3 inch, warna anodize', vol: 180, sat: 'm²', hsat: 950000, real: 172350000 },
              { no: 'D.3', uraian: 'Atap rangka baja ringan + genteng', sub: 'Rangka galvanis BMT 0.75mm', vol: 2800, sat: 'm²', hsat: 375000, real: 1052000000 },
              { no: 'D.4', uraian: 'Keramik lantai 60x60 Polish', sub: 'Brand Asia Tile, warna abu', vol: 2500, sat: 'm²', hsat: 185000, real: 462500000 },
              { no: 'D.5', uraian: 'Cat dinding interior & eksterior', sub: '2 lapis + cat dasar', vol: 6400, sat: 'm²', hsat: 55000, real: 352000000 },
            ]
          },
          {
            divisi: 'E. PEKERJAAN MEP', items: [
              { no: 'E.1', uraian: 'Instalasi listrik & panel', sub: 'Daya 197kVA, kabel NYM', vol: 1, sat: 'Ls', hsat: 285000000, real: 278000000 },
              { no: 'E.2', uraian: 'Plumbing air bersih & kotor', sub: 'Pipa PPR PN-20 & PVC AW', vol: 1, sat: 'Ls', hsat: 145000000, real: 138500000 },
              { no: 'E.3', uraian: 'AC split & ducting', sub: '24 unit, Daikin Inverter', vol: 24, sat: 'unit', hsat: 8500000, real: 202000000 },
              { no: 'E.4', uraian: 'Fire suppression & hydrant', sub: 'FM200 sistem + box hydrant', vol: 1, sat: 'Ls', hsat: 95000000, real: 0 },
            ]
          },
        ],
        3: [
          {
            divisi: 'A. PEKERJAAN PERSIAPAN', items: [
              { no: 'A.1', uraian: 'Pembongkaran interior lama', sub: 'Termasuk pembuangan puing', vol: 1, sat: 'Ls', hsat: 25000000, real: 23500000 },
              { no: 'A.2', uraian: 'Proteksi & cover area kerja', sub: 'Plastik UV + kayu lapis', vol: 450, sat: 'm²', hsat: 35000, real: 15750000 },
            ]
          },
          {
            divisi: 'B. PEKERJAAN LANTAI', items: [
              { no: 'B.1', uraian: 'Epoxy coating lantai 3mm', sub: 'Self leveling, warna abu', vol: 1200, sat: 'm²', hsat: 185000, real: 227000000 },
              { no: 'B.2', uraian: 'Vinyl plank premium 6mm', sub: 'Brand LG Hausys, oak series', vol: 380, sat: 'm²', hsat: 280000, real: 112000000 },
              { no: 'B.3', uraian: 'Skirting aluminium anodize', sub: 'Tinggi 10cm', vol: 320, sat: 'm\'', hsat: 85000, real: 27200000 },
            ]
          },
          {
            divisi: 'C. PEKERJAAN DINDING & PLAFOND', items: [
              { no: 'C.1', uraian: 'Partisi kaca tempered 12mm', sub: 'Frameless + hardware', vol: 180, sat: 'm²', hsat: 950000, real: 175500000 },
              { no: 'C.2', uraian: 'Wallpaper & wall panel kayu', sub: 'Vinyl + MDF panel oak', vol: 420, sat: 'm²', hsat: 320000, real: 142800000 },
              { no: 'C.3', uraian: 'Plafond gypsum board 9mm', sub: 'Termasuk rangka hollow galvanis', vol: 1200, sat: 'm²', hsat: 185000, real: 232000000 },
            ]
          },
          {
            divisi: 'D. PEKERJAAN MEP INTERIOR', items: [
              { no: 'D.1', uraian: 'Instalasi listrik interior', sub: 'LED downlight + track light', vol: 1, sat: 'Ls', hsat: 185000000, real: 193500000 },
              { no: 'D.2', uraian: 'AC VRV Daikin system', sub: '18 indoor unit', vol: 18, sat: 'unit', hsat: 12500000, real: 225000000 },
              { no: 'D.3', uraian: 'Fire alarm & detector', sub: 'Sistem addressable', vol: 1, sat: 'Ls', hsat: 45000000, real: 0 },
            ]
          },
        ],
      },
      termin: [
        {
          projId: 1, projName: 'Expansion Factory II', items: [
            { no: 1, nama: 'Uang Muka', syarat: 'Kontrak ditandatangani', pct: 20, status: 'paid', tgl: '15 Feb 2025' },
            { no: 2, nama: 'Termin I', syarat: 'Progress ≥ 30%', pct: 25, status: 'paid', tgl: '10 Apr 2025' },
            { no: 3, nama: 'Termin II', syarat: 'Progress ≥ 60%', pct: 25, status: 'pending', tgl: null },
            { no: 4, nama: 'Termin III', syarat: 'Progress ≥ 85%', pct: 20, status: 'locked', tgl: null },
            { no: 5, nama: 'Retensi', syarat: 'Serah terima + masa pemeliharaan 6 bulan', pct: 5, status: 'locked', tgl: null },
          ]
        },
        {
          projId: 2, projName: 'Gedung TGK Unilever', items: [
            { no: 1, nama: 'Uang Muka', syarat: 'Kontrak ditandatangani', pct: 20, status: 'paid', tgl: '01 Mar 2025' },
            { no: 2, nama: 'Termin I', syarat: 'Progress ≥ 30%', pct: 20, status: 'paid', tgl: '20 Apr 2025' },
            { no: 3, nama: 'Termin II', syarat: 'Progress ≥ 50%', pct: 20, status: 'pending', tgl: null },
            { no: 4, nama: 'Termin III', syarat: 'Progress ≥ 75%', pct: 20, status: 'locked', tgl: null },
            { no: 5, nama: 'Termin IV', syarat: 'Progress ≥ 90%', pct: 15, status: 'locked', tgl: null },
            { no: 6, nama: 'Retensi', syarat: 'Serah terima + masa pemeliharaan 12 bulan', pct: 5, status: 'locked', tgl: null },
          ]
        },
        {
          projId: 3, projName: 'Jl. Hashmicro Office', items: [
            { no: 1, nama: 'Uang Muka', syarat: 'Kontrak ditandatangani', pct: 20, status: 'paid', tgl: '10 Jan 2025' },
            { no: 2, nama: 'Termin I', syarat: 'Progress ≥ 40%', pct: 30, status: 'paid', tgl: '18 Mar 2025' },
            { no: 3, nama: 'Termin II', syarat: 'Progress ≥ 80%', pct: 30, status: 'pending', tgl: null },
            { no: 4, nama: 'Retensi', syarat: 'Serah terima + masa pemeliharaan 3 bulan', pct: 5, status: 'locked', tgl: null },
          ]
        },
      ],
      auditLog: [
        { action: 'Menyetujui Budget Change Expansion Factory II — Rp 850 juta', who: 'Andi Rachman', role: 'admin', tgl: '16:42 · Hari ini', color: 'var(--green)' },
        { action: 'Menolak Purchase Request duplikat besi beton', who: 'Andi Rachman', role: 'admin', tgl: '14:05 · Hari ini', color: 'var(--red)' },
        { action: 'Export BOQ Excel — Gedung TGK Unilever', who: 'Andi Rachman', role: 'admin', tgl: '11:30 · Hari ini', color: 'var(--blue)' },
        { action: 'Update progress fisik Villa Sentul → 45%', who: 'Dian Kusuma', role: 'manager', tgl: '09:20 · Hari ini', color: 'var(--brand)' },
        { action: 'Submit termin I Expansion Factory II untuk approval', who: 'Roni Firmansyah', role: 'manager', tgl: '08:55 · Hari ini', color: 'var(--amber)' },
        { action: 'Upload shop drawing Nehemia Wall — rev.02', who: 'Agus Pranoto', role: 'staff', tgl: '08:10 · Hari ini', color: 'var(--purple)' },
        { action: 'Completion Sign-off Kantor PT Blank — disetujui', who: 'Andi Rachman', role: 'admin', tgl: '17:22 · Kemarin', color: 'var(--green)' },
        { action: 'Input volume borongan Pekerjaan Struktur Kolom', who: 'Roni Firmansyah', role: 'staff', tgl: '15:40 · Kemarin', color: 'var(--brand)' },
        { action: 'Revisi RAB v3 Interior Restaurant — disubmit', who: 'Dian Kusuma', role: 'manager', tgl: '14:15 · Kemarin', color: 'var(--amber)' },
        { action: 'Login sistem', who: 'Farhan Maulana', role: 'staff', tgl: '08:01 · Kemarin', color: 'var(--tx4)' },
      ],
    });

    const ST = {
      filter: { status: 'all', search: '' },
      tableFilter: 'all',
      approvals: SRC.approvals.map(a => ({ ...a })),
      currentRole: 'admin',
      get pendingCount() { return this.approvals.filter(a => !a.dismissed).length },
    };

    const SP = { progress: 'sp-progress', planning: 'sp-planning', done: 'sp-done', hold: 'sp-hold' };
    const SL = { progress: 'Berjalan', planning: 'Planning', done: 'Selesai', hold: 'On Hold' };
    const IC = { amber: 'var(--amber)', red: 'var(--red)', blue: 'var(--blue)', green: 'var(--green)' };
    const IB = { amber: 'var(--amber-soft)', red: 'var(--red-soft)', blue: 'var(--blue-soft)', green: 'var(--green-soft)' };
    const ISVG = {
      amber: `<path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/>`,
      red: `<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>`,
      blue: `<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>`,
      green: `<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>`,
    };
    const fmt = n => 'Rp ' + n.toFixed(1) + 'M';
    const fmtRp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    const sel = {
      projects() {
        return SRC.projects.filter(p => {
          const ms = ST.filter.status === 'all' || p.status === ST.filter.status;
          const mq = !ST.filter.search || p.name.toLowerCase().includes(ST.filter.search.toLowerCase()) || p.pm.toLowerCase().includes(ST.filter.search.toLowerCase());
          return ms && mq;
        })
      },
      tableProjects() { return this.projects().filter(p => ST.tableFilter === 'all' || p.status === ST.tableFilter) },
      pendingApprovals() { return ST.approvals.filter(a => !a.dismissed) },
    };
