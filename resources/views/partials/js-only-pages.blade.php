<div class="page {{ ($activePage ?? 'dashboard') === 'termin' ? 'active' : '' }}" id="page-termin">
        <div style="display:flex;align-items:center;gap:10px;padding:10px 14px;background:rgba(31,97,141,.07);border:1px solid rgba(31,97,141,.2);border-radius:8px;margin-bottom:16px;font-size:12.5px;color:#1F618D"
            class="staff-only">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
            <span>Halaman ini tersedia untuk <strong>Admin</strong> dan <strong>Manager</strong>. Akses Anda sebagai Staff
                dibatasi.</span>
        </div>
        <div class="page-hd">
            <div class="page-hd-left">
                <div class="page-title">Termin & Pembayaran</div>
                <div class="page-desc">Jadwal termin per proyek — syarat, nilai, dan status pencairan</div>
            </div>
            <div class="page-hd-cta">
                <button class="btn-cta-primary manager-only" onclick="openModal('ajukanTermin')" style="display:flex">Ajukan
                    Termin</button>
            </div>
        </div>
        <div id="terminContent"></div>
    </div>

    {{-- ════════ PAGE: GANTT ════════ --}}
    <div class="page {{ ($activePage ?? 'dashboard') === 'gantt' ? 'active' : '' }}" id="page-gantt">
        <div style="display:flex;align-items:center;gap:10px;padding:10px 14px;background:rgba(31,97,141,.07);border:1px solid rgba(31,97,141,.2);border-radius:8px;margin-bottom:16px;font-size:12.5px;color:#1F618D"
            class="staff-only">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
            <span>Halaman ini tersedia untuk <strong>Admin</strong> dan <strong>Manager</strong>.</span>
        </div>
        <div class="page-hd">
            <div class="page-hd-left">
                <div class="page-title">Gantt Chart</div>
                <div class="page-desc">Timeline pekerjaan proyek Q2 2025 · Garis merah = Hari ini</div>
            </div>
        </div>
        <div class="chart-card">
            <div class="chart-hd">
                <div class="chart-title">Timeline Proyek</div>
                <div class="chart-sub">Apr – Sep 2025</div>
            </div>
            <div style="display:flex;margin-left:165px;margin-bottom:6px">
                <div style="flex:1;display:flex;">
                    <span style="flex:1;font-size:10px;color:var(--tx3);text-align:center">Apr</span>
                    <span style="flex:1;font-size:10px;color:var(--tx3);text-align:center">Mei</span>
                    <span style="flex:1;font-size:10px;color:var(--tx3);text-align:center">Jun</span>
                    <span style="flex:1;font-size:10px;color:var(--tx3);text-align:center">Jul</span>
                    <span style="flex:1;font-size:10px;color:var(--tx3);text-align:center">Agu</span>
                    <span style="flex:1;font-size:10px;color:var(--tx3);text-align:center">Sep</span>
                </div>
            </div>
            <div class="gantt-wrap" id="ganttWrap"></div>
        </div>
    </div>

    {{-- ════════ PAGE: BUDGET ════════ --}}
    <div class="page {{ ($activePage ?? 'dashboard') === 'budget' ? 'active' : '' }}" id="page-budget">
        <div style="display:flex;align-items:center;gap:10px;padding:10px 14px;background:rgba(31,97,141,.07);border:1px solid rgba(31,97,141,.2);border-radius:8px;margin-bottom:16px;font-size:12.5px;color:#1F618D"
            class="staff-only">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
            <span>Halaman ini tersedia untuk <strong>Admin</strong> dan <strong>Manager</strong>.</span>
        </div>
        <div class="page-hd">
            <div class="page-hd-left">
                <div class="page-title">Budget & Variance</div>
                <div class="page-desc">Analisis realisasi biaya vs anggaran per proyek</div>
            </div>
            <div class="page-hd-cta">
                <button class="btn-cta-secondary admin-only" onclick="simulateExport('Laporan Budget Variance')"
                    style="display:flex">Export Laporan</button>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:13px;margin-bottom:18px" id="budgetSummGrid"></div>
        <div class="table-card">
            <div style="overflow-x:auto">
                <table>
                    <thead>
                        <tr>
                            <th>Proyek</th>
                            <th style="text-align:right">Nilai Kontrak</th>
                            <th style="text-align:right">Realisasi</th>
                            <th style="text-align:right">Deviasi</th>
                            <th>Serapan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="budgetBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ════════ PAGE: AUDIT (Admin only) ════════ --}}
    <div class="page {{ ($activePage ?? 'dashboard') === 'audit' ? 'active' : '' }}" id="page-audit">
        <div style="display:flex;align-items:center;gap:10px;padding:10px 14px;background:rgba(192,57,43,.07);border:1px solid rgba(192,57,43,.2);border-radius:8px;margin-bottom:16px;font-size:12.5px;color:var(--red)"
            class="manager-only staff-only">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="11" width="18" height="11" rx="2" />
                <path d="M7 11V7a5 5 0 0110 0v4" />
            </svg>
            <span>Halaman ini hanya dapat diakses oleh <strong>Admin</strong>.</span>
        </div>
        <div class="page-hd">
            <div class="page-hd-left">
                <div class="page-title">Audit Trail</div>
                <div class="page-desc">Riwayat seluruh tindakan di sistem</div>
            </div>
            <div class="page-hd-cta">
                <button class="btn-cta-secondary" onclick="simulateExport('Audit Trail')">Export Log</button>
            </div>
        </div>
        <div class="card">
            <div class="audit-list" id="auditList"></div>
        </div>
    </div>

    {{-- ════════ PAGE: EXPORT (Admin only) ════════ --}}
    <div class="page {{ ($activePage ?? 'dashboard') === 'export' ? 'active' : '' }}" id="page-export">
        <div style="display:flex;align-items:center;gap:10px;padding:10px 14px;background:rgba(192,57,43,.07);border:1px solid rgba(192,57,43,.2);border-radius:8px;margin-bottom:16px;font-size:12.5px;color:var(--red)"
            class="manager-only staff-only">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="11" width="18" height="11" rx="2" />
                <path d="M7 11V7a5 5 0 0110 0v4" />
            </svg>
            <span>Halaman ini hanya dapat diakses oleh <strong>Admin</strong>.</span>
        </div>
        <div class="page-hd">
            <div class="page-hd-left">
                <div class="page-title">Export & Laporan</div>
                <div class="page-desc">Unduh laporan dalam berbagai format</div>
            </div>
        </div>
        <div class="export-grid">
            <div class="export-card" onclick="simulateExport('Executive Report PDF')">
                <div class="export-icon" style="background:var(--red-soft)"><svg viewBox="0 0 24 24" fill="none"
                        stroke="var(--red)" stroke-width="1.8">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                    </svg></div>
                <div>
                    <div class="export-name">Executive Report PDF</div>
                    <div class="export-desc">Ringkasan eksekutif lengkap termasuk insight, KPI, dan rekomendasi</div>
                </div>
            </div>
            <div class="export-card" onclick="simulateExport('BOQ / RAB Excel')">
                <div class="export-icon" style="background:var(--green-soft)"><svg viewBox="0 0 24 24" fill="none"
                        stroke="var(--green)" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" />
                        <line x1="3" y1="9" x2="21" y2="9" />
                        <line x1="9" y1="21" x2="9" y2="9" />
                    </svg></div>
                <div>
                    <div class="export-name">BOQ / RAB Excel (.xlsx)</div>
                    <div class="export-desc">Rincian lengkap BOQ per divisi pekerjaan — semua proyek aktif</div>
                </div>
            </div>
            <div class="export-card" onclick="simulateExport('Laporan Budget Variance')">
                <div class="export-icon" style="background:var(--blue-soft)"><svg viewBox="0 0 24 24" fill="none"
                        stroke="var(--blue)" stroke-width="1.8">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                    </svg></div>
                <div>
                    <div class="export-name">Laporan Budget Variance</div>
                    <div class="export-desc">Analisis perbandingan anggaran vs realisasi dengan tren dan proyeksi</div>
                </div>
            </div>
            <div class="export-card" onclick="simulateExport('Progress Report')">
                <div class="export-icon" style="background:var(--purple-soft)"><svg viewBox="0 0 24 24" fill="none"
                        stroke="var(--purple)" stroke-width="1.8">
                        <rect x="3" y="3" width="7" height="7" rx="1" />
                        <rect x="14" y="3" width="7" height="7" rx="1" />
                        <rect x="3" y="14" width="7" height="7" rx="1" />
                        <rect x="14" y="14" width="7" height="7" rx="1" />
                    </svg></div>
                <div>
                    <div class="export-name">Laporan Progress Fisik</div>
                    <div class="export-desc">Laporan kemajuan fisik lapangan per proyek termasuk S-Curve</div>
                </div>
            </div>
            <div class="export-card" onclick="simulateExport('Termin Summary')">
                <div class="export-icon" style="background:var(--amber-soft)"><svg viewBox="0 0 24 24" fill="none"
                        stroke="var(--amber)" stroke-width="1.8">
                        <rect x="1" y="4" width="22" height="16" rx="2" />
                        <line x1="1" y1="10" x2="23" y2="10" />
                    </svg></div>
                <div>
                    <div class="export-name">Summary Termin & Pembayaran</div>
                    <div class="export-desc">Status termin dan pencairan semua proyek termasuk retensi</div>
                </div>
            </div>
            <div class="export-card" onclick="simulateExport('Audit Trail')">
                <div class="export-icon" style="background:rgba(108,52,131,.1)"><svg viewBox="0 0 24 24" fill="none"
                        stroke="var(--purple)" stroke-width="1.8">
                        <path d="M9 12h6M9 16h6M9 8h6M5 3h14a2 2 0 012 2v16a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
                    </svg></div>
                <div>
                    <div class="export-name">Audit Trail Lengkap</div>
                    <div class="export-desc">Seluruh riwayat tindakan dan persetujuan di sistem dalam periode</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ════════ PAGE: SETTINGS ════════ --}}
    <div class="page {{ ($activePage ?? 'dashboard') === 'settings' ? 'active' : '' }}" id="page-settings">
        <div class="page-hd">
            <div class="page-hd-left">
                <div class="page-title">Pengaturan</div>
                <div class="page-desc">Konfigurasi sistem dan preferensi pengguna</div>
            </div>
        </div>

        {{-- Role Access Summary Card --}}
        <div
            style="background:var(--bg2);border:1px solid var(--border2);border-radius:var(--r-lg);padding:20px 22px;margin-bottom:20px">
            <div
                style="font-family:var(--ff-head);font-size:14px;font-weight:700;color:var(--tx);margin-bottom:14px;display:flex;align-items:center;gap:8px">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--brand)" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                </svg>
                Hak Akses Sesi Aktif
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px">
                <div style="padding:10px 14px;border-radius:8px;border:1px solid var(--border)" class="admin-only">
                    <div style="font-size:11px;font-weight:700;color:var(--brand);margin-bottom:6px">✅ Akses Admin (Penuh)
                    </div>
                    <div style="font-size:11px;color:var(--tx3);line-height:1.6">Dashboard · Proyek · BOQ · Progress ·
                        Termin · Gantt · Budget · Audit Trail · Export · Pengaturan</div>
                </div>
                <div style="padding:10px 14px;border-radius:8px;border:1px solid var(--border)" class="manager-only">
                    <div style="font-size:11px;font-weight:700;color:#1F618D;margin-bottom:6px">🔒 Akses Manager (Terbatas)
                    </div>
                    <div style="font-size:11px;color:var(--tx3);line-height:1.6">Dashboard · Proyek · BOQ · Progress ·
                        Termin · Gantt · Budget · Pengaturan<br><span style="color:var(--red)">✗ Audit Trail &amp; Export
                            (Admin only)</span></div>
                </div>
                <div style="padding:10px 14px;border-radius:8px;border:1px solid var(--border)" class="staff-only">
                    <div style="font-size:11px;font-weight:700;color:var(--green);margin-bottom:6px">🔒 Akses Staff (Input
                        Only)</div>
                    <div style="font-size:11px;color:var(--tx3);line-height:1.6">Dashboard · BOQ · Progress ·
                        Pengaturan<br><span style="color:var(--red)">✗ Termin, Budget, Gantt, Audit, Export</span></div>
                </div>
            </div>
        </div>

        <div class="sett-card">
            <div class="sett-title">Profil Pengguna</div>
            <div class="sett-row">
                <div>
                    <div class="sett-lbl">Nama Lengkap</div>
                    <div class="sett-sub">Ditampilkan di seluruh sistem</div>
                </div>
                <input class="sett-input" value="{{ auth()->user()->name }}">
            </div>
            <div class="sett-row">
                <div>
                    <div class="sett-lbl">Email</div>
                </div>
                <input class="sett-input" value="{{ auth()->user()->email }}" readonly>
            </div>
            <div class="sett-row">
                <div>
                    <div class="sett-lbl">Role Sistem</div>
                    <div class="sett-sub">Menentukan akses fitur dan menu yang tersedia</div>
                </div>
                <span class="role-pill role-{{ auth()->user()->role }}" id="settRolePill">
                    {{ auth()->user()->rolePillLabel() }} —
                    @if(auth()->user()->isAdmin()) Akses Penuh
                    @elseif(auth()->user()->isManager()) Akses Terbatas
                    @else Input Only
                    @endif
                </span>
            </div>
        </div>

        <div class="sett-card">
            <div class="sett-title">Parameter Proyek</div>
            <div class="sett-row">
                <div>
                    <div class="sett-lbl">Persentase Retensi</div>
                    <div class="sett-sub">Standar retensi jaminan pekerjaan</div>
                </div>
                <input class="sett-input" value="5%" style="width:80px">
            </div>
            <div class="sett-row">
                <div>
                    <div class="sett-lbl">Threshold Over Budget</div>
                    <div class="sett-sub">Alert muncul jika realisasi melebihi nilai ini</div>
                </div>
                <input class="sett-input" value="100%" style="width:80px">
            </div>
            <div class="sett-row">
                <div>
                    <div class="sett-lbl">Mata Uang</div>
                </div>
                <select class="tb-select">
                    <option>IDR (Rupiah)</option>
                    <option>USD</option>
                </select>
            </div>
        </div>

        <div class="sett-card">
            <div class="sett-title">Notifikasi</div>
            <div class="sett-row">
                <div>
                    <div class="sett-lbl">Alert Over Budget</div>
                    <div class="sett-sub">Notifikasi saat realisasi melebihi RAB</div>
                </div>
                <label class="toggle"><input type="checkbox" checked><span class="toggle-slider"></span></label>
            </div>
            <div class="sett-row">
                <div>
                    <div class="sett-lbl">Notifikasi Approval</div>
                    <div class="sett-sub">Ingatkan jika ada approval menunggu lebih dari 2 jam</div>
                </div>
                <label class="toggle"><input type="checkbox" checked><span class="toggle-slider"></span></label>
            </div>
            <div class="sett-row">
                <div>
                    <div class="sett-lbl">Email Digest Harian</div>
                    <div class="sett-sub">Ringkasan harian dikirim ke email</div>
                </div>
                <label class="toggle"><input type="checkbox"><span class="toggle-slider"></span></label>
            </div>
        </div>

        <div class="sett-card">
            <div class="sett-title">Tampilan</div>
            <div class="sett-row">
                <div>
                    <div class="sett-lbl">Tema</div>
                    <div class="sett-sub" id="themeCurrentLabel">Otomatis (mengikuti pengaturan OS)</div>
                </div>
                <div style="display:flex;gap:4px">
                    <button class="tb-btn" id="themeLight" onclick="setTheme('light')" aria-pressed="false">☀️
                        Terang</button>
                    <button class="tb-btn active" id="themeAuto" onclick="setTheme('auto')" aria-pressed="true">🌓
                        Auto</button>
                    <button class="tb-btn" id="themeDark" onclick="setTheme('dark')" aria-pressed="false">🌙 Gelap</button>
                </div>
            </div>
        </div>

        {{-- Danger zone --}}
        <div class="sett-card" style="border-color:var(--red-border)">
            <div class="sett-title" style="color:var(--red)">Zona Berbahaya</div>
            <div class="sett-row">
                <div>
                    <div class="sett-lbl">Keluar dari Sistem</div>
                    <div class="sett-sub">Akhiri sesi aktif Anda</div>
                </div>
                <button class="btn-cta-secondary" style="border-color:var(--red-border);color:var(--red)"
                    onclick="handleLogout()">Keluar</button>
            </div>
        </div>
    </div>