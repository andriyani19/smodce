(function () {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

    /* ============ BUNGKUS TABEL (agar hanya tabel yang geser) ============ */
  $$('.table').forEach(t => {
    if (t.parentElement.classList.contains('table-scroll')) return;
    const w = document.createElement('div');
    w.className = 'table-scroll';
    t.parentNode.insertBefore(w, t);
    w.appendChild(t);
  });

  /* ============ RIPPLE TOMBOL ============ */
  if (!reduce) {
    document.addEventListener('click', e => {
      const b = e.target.closest('.btn-pink,.btn-outline,.icon-btn,.mini,.logout,.menu-btn,.menu a');
      if (!b) return;
      const r = b.getBoundingClientRect();
      const size = Math.max(r.width, r.height) * 2;
      const s = document.createElement('span');
      s.className = 'ripple';
      s.style.width = s.style.height = size + 'px';
      s.style.left = (e.clientX - r.left - size / 2) + 'px';
      s.style.top  = (e.clientY - r.top - size / 2) + 'px';
      b.appendChild(s);
      setTimeout(() => s.remove(), 500);
    });
  }

  /* ============ TOMBOL LINK (gembok & Batal): tunggu animasi dulu baru pindah halaman ============ */
  if (!reduce) {
    document.addEventListener('click', e => {
      const a = e.target.closest('a.menu-btn[href], a.btn-outline[href]');
      if (!a || e.ctrlKey || e.metaKey || e.shiftKey || a.target === '_blank') return;
      e.preventDefault();
      setTimeout(() => { window.location.href = a.href; }, 350);
    });
  }

  /* ============ PESAN SUKSES HILANG SENDIRI ============ */
  const alert = document.querySelector('.alert');
  if (alert) setTimeout(() => alert.classList.add('hide'), 4500);
})();