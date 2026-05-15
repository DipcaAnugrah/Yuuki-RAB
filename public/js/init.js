/* KonstruksiPro v6 — App Init & DOMContentLoaded */
/* Depends on: data.js, render.js, charts.js, ui.js, modal.js, auth.js */

    // ═══════════════════════════════════════════════
    //  INIT
    // ═══════════════════════════════════════════════
    document.addEventListener('DOMContentLoaded', () => {
      renderDashTable();
      renderApprList('dashApprList');
      renderAllProj();
      renderBarChart();
      renderDonut();
      renderPFK();
      renderSCurve();
      renderGantt();
      renderBudget();
      renderTermin();
      renderAudit();
      initBOQProjGrid();

      // Live clock
      const syncEl = document.getElementById('syncLabel');
      function tick() { const n = new Date(); syncEl.textContent = n.getHours() + ':' + String(n.getMinutes()).padStart(2, '0') }
      tick(); setInterval(tick, 60000);

      // Load session (auth check) — harus sebelum restore page
      loadSession();

      // ── Restore halaman aktif dari URL query param (?page=termin) ──────────
      // Mekanisme lama (sessionStorage kp_redirectPage) diganti URL query param
      // agar server bisa langsung me-render halaman yang benar sebagai active.
      //
      // PENTING: JANGAN panggil showPage() di sini.
      // showPage() dari ui.js selalu memanggil showLoading() → setTimeout 150ms
      // yang menyebabkan loading overlay muncul sekilas (flash ke spinner).
      // Sebagai gantinya, kita sync state DOM secara langsung & sinkron.
      try {
        const urlParams   = new URLSearchParams(window.location.search);
        const urlPage     = urlParams.get('page');           // dari ?page=termin
        const storePage   = sessionStorage.getItem('kp_redirectPage'); // fallback lama
        const restorePage = urlPage || storePage;

        // Hapus sessionStorage lama agar tidak loop
        if (storePage) sessionStorage.removeItem('kp_redirectPage');

        if (restorePage) {
          // ── 1. Hapus style anti-flash yang diinjeksi di <head> ──────────────
          //    (style itu hanya untuk mencegah flash selama parse HTML berlangsung)
          const antiFlash = document.getElementById('kp-anti-flash');
          if (antiFlash) antiFlash.parentNode.removeChild(antiFlash);

          // ── 2. Sinkronkan state .page dan .nav-item langsung (tanpa overlay) ─
          document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
          document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));

          const pageEl = document.getElementById('page-' + restorePage);
          const navEl  = document.getElementById('nav-'  + restorePage);
          if (pageEl) pageEl.classList.add('active');
          if (navEl)  navEl.classList.add('active');

          // ── 3. Update topbar title ──────────────────────────────────────────
          const titles = {
            termin: 'Termin & Pembayaran', gantt: 'Gantt Chart',
            budget: 'Budget & Variance',   settings: 'Pengaturan',
          };
          const titleEl = document.getElementById('topbarTitle');
          if (titleEl && titles[restorePage]) titleEl.textContent = titles[restorePage];

          // ── 4. Sync sessionStorage ──────────────────────────────────────────
          try { sessionStorage.setItem('kp_activePage', restorePage); } catch(e) {}

          // ── 5. Bersihkan URL query param (?page=) ──────────────────────────
          //    Mencegah halaman yang sama tampil lagi saat user tekan Refresh
          try { window.history.replaceState(null, '', window.location.pathname); } catch(e) {}
        }
      } catch (e) { }

      // Welcome toast — nama & role dari session
      setTimeout(() => {
        try {
          const u = JSON.parse(sessionStorage.getItem('kp_user') || '{}');
          const roleLabel = { admin: 'Admin', manager: 'Manager', staff: 'Staff' }[u.role] || u.role || 'Pengguna';
          toast('Selamat datang, ' + (u.name || 'Pengguna') + ' · Sesi ' + roleLabel + ' aktif', 'blue');
        } catch (e) { toast('Selamat datang kembali!', 'blue'); }
      }, 500);

      // Init theme from storage
      const savedTheme = localStorage.getItem('kp_theme') || 'auto';
      applyTheme(savedTheme);
      updateThemeUI(savedTheme);
    });