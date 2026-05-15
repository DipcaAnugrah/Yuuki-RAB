/* KonstruksiPro v6 — Modal Management */
/* Depends on: — */

    // ═══════════════════════════════════════════════
    //  MODAL MANAGEMENT
    // ═══════════════════════════════════════════════
    function openModal(id) {
      const el = document.getElementById('modal-' + id);
      if (!el) return;
      el.style.display = 'flex';
      el.classList.add('show');
      document.body.style.overflow = 'hidden';
      // Trap focus
      const firstFocusable = el.querySelector('input,select,textarea,button:not(.modal-close)');
      if (firstFocusable) setTimeout(() => firstFocusable.focus(), 120);
    }

    function closeModalById(fullId) {
      const el = document.getElementById(fullId);
      if (!el) return;
      el.classList.remove('show');
      el.style.display = 'none';
      document.body.style.overflow = '';
    }

    // Close modals on overlay click
    document.addEventListener('click', e => {
      if (e.target.classList.contains('modal-overlay')) {
        closeModalById(e.target.id);
      }
    });

    // Close modals on Escape (extend existing keydown)
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.show, .modal-overlay[style*="flex"]').forEach(m => closeModalById(m.id));
      }
    });

    // ── SAVE PROYEK handler ──────────────────────
    function handleSaveProyek() {
      closeModalById('modal-projBaru');
      toast('Proyek baru berhasil ditambahkan', 'green');
    }

    // ── FILTER handler ───────────────────────────
    function applyFilter() {
      const status = document.getElementById('filterStatusSelect')?.value || 'all';
      ST.filter.status = status;
      closeModalById('modal-filterProyek');
      renderAllProj();
      renderDashTable();
      const label = status === 'all' ? 'Semua proyek' : status;
      toast('Filter diterapkan: ' + label, 'blue');
    }

    // ── PROGRESS PREVIEW ─────────────────────────
    function updateProgPreview(val) {
      const bar = document.getElementById('progPreviewBar');
      const fill = document.getElementById('progPreviewFill');
      const label = document.getElementById('progPreviewLabel');
      if (!bar || !fill || !label) return;
      const v = Math.min(100, Math.max(0, parseInt(val) || 0));
      bar.style.display = v > 0 ? 'block' : 'none';
      fill.style.width = v + '%';
      fill.style.background = v >= 90 ? 'var(--green)' : v >= 60 ? 'var(--blue)' : v >= 30 ? 'var(--amber)' : 'var(--red)';
      label.textContent = v + '% — ' + (v >= 90 ? 'Hampir selesai' : v >= 60 ? 'Progress baik' : v >= 30 ? 'Sedang berjalan' : 'Awal pengerjaan');
    }
