/* KonstruksiPro v6 — Login Logic */

    // ── DEMO ACCOUNTS ──────────────────────────────────────
    const DEMO_USERS = {
      'admin@konstruksipro.id':   { pwd: 'Admin@123', role: 'admin',   name: 'Andi Rachman',    title: 'Project Director' },
      'manager@konstruksipro.id': { pwd: 'Mgr@123',   role: 'manager', name: 'Dian Kusuma',     title: 'Project Manager' },
      'staff@konstruksipro.id':   { pwd: 'Staff@123', role: 'staff',   name: 'Roni Firmansyah', title: 'Site Engineer' },
    };

    // ── ROLE → DASHBOARD TARGET PAGE ──────────────────────
    // Setiap role diarahkan ke halaman awal yang sesuai
    const ROLE_LANDING = {
      admin:   { page: 'dashboard', label: 'Admin Dashboard' },
      manager: { page: 'progress',  label: 'Progress Proyek' },
      staff:   { page: 'boq',       label: 'BOQ & RAB' },
    };

    // ── THEME ──────────────────────────────────────────────
    (function () {
      const t = localStorage.getItem('kp_theme') || 'auto';
      if (t === 'dark') document.documentElement.setAttribute('data-theme', 'dark');
      else if (t === 'light') document.documentElement.setAttribute('data-theme', 'light');
    })();

    // ── REDIRECT IF ALREADY LOGGED IN ─────────────────────
    (function () {
      const raw = sessionStorage.getItem('kp_user');
      if (raw) {
        try {
          const user = JSON.parse(raw);
          const landing = ROLE_LANDING[user.role] || ROLE_LANDING.admin;
          // Store intended landing page, then redirect
          sessionStorage.setItem('kp_activePage', landing.page);
          window.location.href = 'dashboard.html';
        } catch(e) {
          sessionStorage.removeItem('kp_user');
        }
      }
    })();

    // ── FILL DEMO ──────────────────────────────────────────
    function fillDemo(email, pwd, role) {
      document.getElementById('email').value = email;
      document.getElementById('password').value = pwd;
      clearErrors();
      document.getElementById('email').classList.add('success');
      document.getElementById('password').classList.add('success');
      const landing = ROLE_LANDING[role];
      showToast(`Akun demo ${role} siap — akan diarahkan ke ${landing.label}`, 'blue');
    }

    // ── TOGGLE PASSWORD ────────────────────────────────────
    function togglePwd(inputId, iconId) {
      const inp = document.getElementById(inputId);
      const icon = document.getElementById(iconId);
      const isHidden = inp.type === 'password';
      inp.type = isHidden ? 'text' : 'password';
      icon.innerHTML = isHidden
        ? `<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>`
        : `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
    }

    // ── VALIDATION ─────────────────────────────────────────
    function showFieldError(id, msg) {
      const el = document.getElementById(id);
      el.style.display = 'flex';
      el.querySelector('span').textContent = msg;
    }
    function hideFieldError(id) { document.getElementById(id).style.display = 'none' }
    function clearErrors() {
      ['email', 'password'].forEach(f => {
        document.getElementById(f).classList.remove('error', 'success');
      });
      hideFieldError('emailError');
      hideFieldError('pwdError');
      document.getElementById('alertBox').style.display = 'none';
    }

    function showAlert(msg, type = 'error') {
      const box = document.getElementById('alertBox');
      const icon = type === 'error'
        ? `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`
        : `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>`;
      box.innerHTML = `<div class="alert-banner ${type}">${icon}<span>${msg}</span></div>`;
      box.style.display = 'block';
    }

    // ── LOGIN HANDLER ──────────────────────────────────────
    function handleLogin(e) {
      e.preventDefault();
      clearErrors();

      const email = document.getElementById('email').value.trim();
      const pwd = document.getElementById('password').value;
      let valid = true;

      if (!email) {
        showFieldError('emailError', 'Email tidak boleh kosong');
        document.getElementById('email').classList.add('error');
        valid = false;
      } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showFieldError('emailError', 'Format email tidak valid');
        document.getElementById('email').classList.add('error');
        valid = false;
      }
      if (!pwd) {
        showFieldError('pwdError', 'Kata sandi tidak boleh kosong');
        document.getElementById('password').classList.add('error');
        valid = false;
      }
      if (!valid) return;

      const btn = document.getElementById('loginBtn');
      btn.classList.add('loading');
      btn.disabled = true;

      setTimeout(() => {
        btn.classList.remove('loading');
        btn.disabled = false;

        const user = DEMO_USERS[email];
        if (user && user.pwd === pwd) {
          // Simpan session
          const sessionData = {
            email,
            role: user.role,
            name: user.name,
            title: user.title,
            loginAt: Date.now()
          };
          sessionStorage.setItem('kp_user', JSON.stringify(sessionData));

          // Tentukan halaman landing berdasarkan role
          const landing = ROLE_LANDING[user.role] || ROLE_LANDING.admin;
          sessionStorage.setItem('kp_activePage', landing.page);

          showAlert(`Berhasil masuk sebagai ${user.name} (${user.role}). Mengarahkan ke ${landing.label}...`, 'success');

          // Redirect ke dashboard
          setTimeout(() => {
            window.location.href = 'dashboard.html';
          }, 1000);
        } else {
          showAlert('Email atau kata sandi salah. Coba lagi atau gunakan akun demo di bawah.');
          document.getElementById('email').classList.add('error');
          document.getElementById('password').classList.add('error');
          document.getElementById('password').value = '';
        }
      }, 900);
    }

    function showForgotAlert(e) {
      e.preventDefault();
      showAlert('Tautan reset kata sandi telah dikirim ke email Anda (fitur demo).', 'success');
    }

    // ── TOAST ──────────────────────────────────────────────
    function showToast(msg, type = 'green') {
      const icons = {
        green: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>`,
        red: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>`,
        blue: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`,
      };
      const t = document.createElement('div');
      t.className = `toast-item ${type}`;
      t.innerHTML = `${icons[type] || icons.green}<span>${msg}</span>`;
      document.getElementById('toastStack').appendChild(t);
      setTimeout(() => t.classList.add('show'), 10);
      setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300) }, 3500);
    }

    // ── LIVE VALIDATION ────────────────────────────────────
    document.getElementById('email').addEventListener('blur', function () {
      if (this.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value)) {
        showFieldError('emailError', 'Format email tidak valid');
        this.classList.add('error');
      } else if (this.value) {
        hideFieldError('emailError');
        this.classList.remove('error');
        this.classList.add('success');
      }
    });
    document.getElementById('password').addEventListener('input', function () {
      if (this.value.length >= 6) {
        hideFieldError('pwdError');
        this.classList.remove('error');
      }
    });
  