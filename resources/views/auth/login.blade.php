<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>KonstruksiPro — Masuk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="bg-grid"></div>
<div class="toast-stack" id="toastStack"></div>

<div class="auth-wrap">

    {{-- Brand header --}}
    <div class="brand-header">
        <div class="brand-logo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polygon points="12 2 22 8 22 16 12 22 2 16 2 8"/>
                <line x1="12" y1="2" x2="12" y2="22"/>
                <line x1="2" y1="8" x2="22" y2="8"/>
                <line x1="2" y1="16" x2="22" y2="16"/>
            </svg>
        </div>
        <div class="brand-name">KonstruksiPro</div>
        <div class="brand-sub">RAB Management System · v6</div>
    </div>

    {{-- Auth Card --}}
    <div class="auth-card">
        <div class="auth-card-header">
            <div class="auth-card-title">Selamat Datang Kembali</div>
            <div class="auth-card-sub">Masuk untuk mengakses dashboard sesuai peran Anda</div>
        </div>

        <div class="auth-card-body">

            {{-- Session / Error Alert --}}
            @if(session('status'))
            <div id="alertBox" style="display:block;padding:10px 14px;border-radius:8px;background:rgba(46,125,82,.1);border:1px solid rgba(46,125,82,.25);color:var(--green);font-size:12.5px;margin-bottom:14px">
                {{ session('status') }}
            </div>
            @else
            <div id="alertBox" style="display:none"></div>
            @endif

            @if($errors->any())
            <div style="padding:10px 14px;border-radius:8px;background:rgba(192,57,43,.08);border:1px solid rgba(192,57,43,.22);color:var(--red);font-size:12.5px;margin-bottom:14px">
                {{ $errors->first() }}
            </div>
            @endif

            {{-- Login Form --}}
            <form id="loginForm" method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label" for="email">
                        Email <span class="req">*</span>
                    </label>
                    <div class="input-wrap">
                        <div class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </div>
                        <input class="form-input @error('email') is-invalid @enderror"
                            type="email" id="email" name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@perusahaan.co.id"
                            autocomplete="email" aria-required="true">
                    </div>
                    @error('email')
                    <div class="field-error" style="display:flex">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label" for="password">
                        Kata Sandi <span class="req">*</span>
                    </label>
                    <div class="input-wrap">
                        <div class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0110 0v4"/>
                            </svg>
                        </div>
                        <input class="form-input" type="password" id="password" name="password"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password" aria-required="true">
                        <button type="button" class="input-toggle" onclick="togglePwd('password','eyePwd')" aria-label="Tampilkan/sembunyikan kata sandi">
                            <svg id="eyePwd" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                    <div class="field-error" style="display:flex">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
                </div>

                {{-- Remember + Forgot --}}
                <div class="form-meta">
                    <label class="checkbox-wrap">
                        <input type="checkbox" name="remember" id="remember">
                        <span class="checkbox-label">Ingat saya</span>
                    </label>
                    @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">Lupa kata sandi?</a>
                    @endif
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-submit" id="loginBtn">
                    <span class="btn-txt">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/>
                            <polyline points="10 17 15 12 10 7"/>
                            <line x1="15" y1="12" x2="3" y2="12"/>
                        </svg>
                        Masuk ke Dashboard
                    </span>
                    <div class="spinner-sm"></div>
                </button>
            </form>

            {{-- Redirect info --}}
            <div class="redirect-info" style="margin-top:14px">
                <strong>Arah redirect setelah login:</strong>
                <div class="redirect-row">
                    <span class="demo-badge badge-admin" style="margin:0">Admin</span>
                    <span class="arrow">→</span>
                    <span>Dashboard Admin (akses penuh)</span>
                </div>
                <div class="redirect-row">
                    <span class="demo-badge badge-manager" style="margin:0">Manager</span>
                    <span class="arrow">→</span>
                    <span>Progress Proyek (akses terbatas)</span>
                </div>
                <div class="redirect-row">
                    <span class="demo-badge badge-staff" style="margin:0">Staff</span>
                    <span class="arrow">→</span>
                    <span>BOQ & RAB (input only)</span>
                </div>
            </div>

            {{-- Demo accounts --}}
            <div class="demo-accounts">
                <div class="demo-label">Akun Demo</div>
                <div class="demo-grid">
                    <button type="button" class="demo-btn" onclick="fillDemo('admin@konstruksipro.id','Admin@123')">
                        <span class="demo-badge badge-admin">Admin</span>
                        <div class="demo-email">admin@konstruksipro.id</div>
                    </button>
                    <button type="button" class="demo-btn" onclick="fillDemo('manager@konstruksipro.id','Mgr@123')">
                        <span class="demo-badge badge-manager">Manager</span>
                        <div class="demo-email">manager@konstruksipro.id</div>
                    </button>
                    <button type="button" class="demo-btn" onclick="fillDemo('staff@konstruksipro.id','Staff@123')">
                        <span class="demo-badge badge-staff">Staff</span>
                        <div class="demo-email">staff@konstruksipro.id</div>
                    </button>
                </div>
            </div>

        </div>{{-- /auth-card-body --}}

        <div class="auth-footer">
            @if(Route::has('register'))
            <p>Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a></p>
            @endif
        </div>
    </div>
</div>

<script>
function fillDemo(email, pass) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = pass;
    // Auto-submit setelah 300ms (beri waktu user lihat)
    setTimeout(() => document.getElementById('loginBtn').click(), 300);
}

function togglePwd(inputId, eyeId) {
    const input = document.getElementById(inputId);
    input.type = input.type === 'password' ? 'text' : 'password';
}

// Loading state saat submit
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.disabled = true;
    btn.querySelector('.btn-txt').style.opacity = '0';
    btn.querySelector('.spinner-sm').style.display = 'block';
});
</script>

</body>
</html>
