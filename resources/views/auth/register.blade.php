<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KonstruksiPro — Daftar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
<div class="bg-grid"></div>

<div class="auth-wrap">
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

    <div class="auth-card">
        <div class="auth-card-header">
            <div class="auth-card-title">Buat Akun Baru</div>
            <div class="auth-card-sub">Akun baru akan mendapat akses Staff secara default</div>
        </div>

        <div class="auth-card-body">
            @if($errors->any())
            <div style="padding:10px 14px;border-radius:8px;background:rgba(192,57,43,.08);border:1px solid rgba(192,57,43,.22);color:var(--red);font-size:12.5px;margin-bottom:14px">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap <span class="req">*</span></label>
                    <div class="input-wrap">
                        <div class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                        <input class="form-input" type="text" id="name" name="name"
                            value="{{ old('name') }}" placeholder="Nama lengkap Anda" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email <span class="req">*</span></label>
                    <div class="input-wrap">
                        <div class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </div>
                        <input class="form-input" type="email" id="email" name="email"
                            value="{{ old('email') }}" placeholder="nama@perusahaan.co.id" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Kata Sandi <span class="req">*</span></label>
                    <div class="input-wrap">
                        <div class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0110 0v4"/>
                            </svg>
                        </div>
                        <input class="form-input" type="password" id="password" name="password"
                            placeholder="Min. 8 karakter" required autocomplete="new-password">
                        <button type="button" class="input-toggle" onclick="togglePwd('password','eye1')">
                            <svg id="eye1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi <span class="req">*</span></label>
                    <div class="input-wrap">
                        <div class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0110 0v4"/>
                            </svg>
                        </div>
                        <input class="form-input" type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Ulangi kata sandi" required autocomplete="new-password">
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <span class="btn-txt">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="8.5" cy="7" r="4"/>
                            <line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/>
                        </svg>
                        Buat Akun
                    </span>
                    <div class="spinner-sm"></div>
                </button>
            </form>
        </div>

        <div class="auth-footer">
            <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
        </div>
    </div>
</div>

<script>
function togglePwd(id, eyeId) {
    const inp = document.getElementById(id);
    inp.type = inp.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
