(function () {
  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const rp = n => 'Rp' + Number(n || 0).toLocaleString('id-ID');

  /* ============ SIDEBAR ============ */
  try {
    if (localStorage.getItem('sidebar') === 'collapsed') {
      document.body.classList.add('sidebar-collapsed');
    }
  } catch (e) {}

  const menuBtn = $('#menuBtn');
  if (menuBtn) {
    menuBtn.addEventListener('click', () => {
      const collapsed = document.body.classList.toggle('sidebar-collapsed');
      try { localStorage.setItem('sidebar', collapsed ? 'collapsed' : 'open'); } catch (e) {}
    });
  }

  // Menu yang belum dibuat tidak berpindah halaman
  $$('.menu a.soon').forEach(a => a.addEventListener('click', e => e.preventDefault()));

  /* ============ MODAL ============ */
  const openModal  = m => m && m.classList.add('show');
  const closeModal = m => m && m.classList.remove('show');

  $$('[data-open]').forEach(b =>
    b.addEventListener('click', () => openModal($('#' + b.dataset.open))));
  $$('[data-close]').forEach(b =>
    b.addEventListener('click', () => closeModal(b.closest('.modal'))));
  $$('.modal').forEach(m =>
    m.addEventListener('click', e => { if (e.target === m) closeModal(m); }));
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') $$('.modal.show').forEach(closeModal);
  });

  /* ============ ISI FORM ============ */
  const fill = (form, data) => {
    Object.keys(data).forEach(key => {
      const el = form.querySelector('[name="' + key + '"]');
      if (el && el.type !== 'file' && el.type !== 'hidden') {
        el.value = data[key] == null ? '' : data[key];
      }
    });
  };

  /* ============ KATEGORI "LAINNYA" ============ */
  const syncLain = form => {
    const sel = $('[name="kategori"]', form), box = $('.kat-lain', form);
    if (sel && box) box.hidden = sel.value !== 'lainnya';
  };
  $$('.modal form').forEach(f => {
    const sel = $('[name="kategori"]', f);
    if (sel) {
      sel.addEventListener('change', () => syncLain(f));
      syncLain(f);
    }
  });

  /* ============ EDIT PEMASUKAN ============ */
  const editModal = $('#modal-edit');
  const editForm  = editModal ? $('form', editModal) : null;

  const openEdit = tr => {
    if (!editForm) return;
    const d = JSON.parse(tr.dataset.json);
    editForm.action = tr.dataset.updateUrl;
    $('[name="_id"]', editForm).value = d.id;
    fill(editForm, d);
    syncLain(editForm);
    openModal(editModal);
  };
  $$('[data-edit]').forEach(b =>
    b.addEventListener('click', () => openEdit(b.closest('tr'))));

  /* ============ BAYAR KAS ============ */
  const bayarModal = $('#modal-bayar');
  let syncBayar = () => {};

  if (bayarModal) {
    const sel = $('#b-anggota'), jml = $('#b-jumlah'), total = $('#b-total');
    const tarif = Number(bayarModal.dataset.tarif || 0);

    syncBayar = () => {
      const opt = sel.selectedOptions[0];
      const max = opt ? Number(opt.dataset.belum || 0) : 0;
      if (max) {
        jml.max = max;
        if (Number(jml.value) > max) jml.value = max;
      } else {
        jml.removeAttribute('max');
      }
      total.textContent = 'Total dibayar: ' + rp((Number(jml.value) || 0) * tarif);
    };

    sel.addEventListener('change', () => {
      const o = sel.selectedOptions[0];
      jml.value = o && o.dataset.belum ? o.dataset.belum : 1;
      syncBayar();
    });
    jml.addEventListener('input', syncBayar);

    $$('[data-bayar]').forEach(b => b.addEventListener('click', () => {
      sel.value = b.dataset.anggota;
      jml.value = b.dataset.belum;
      syncBayar();
      openModal(bayarModal);
    }));

    syncBayar();
  }

  /* ============ BUKA LAGI MODAL JIKA VALIDASI GAGAL ============ */
  const reopen = $('#reopen');
  if (reopen) {
    let old = {};
    try { old = JSON.parse(reopen.dataset.old || '{}'); } catch (e) {}
    const f = reopen.dataset.form;

    if (f === 'tambah') {
      const m = $('#modal-tambah'), form = $('form', m);
      fill(form, old);
      syncLain(form);
      openModal(m);
    }

    if (f === 'edit') {
      const row = $$('#tbody tr[data-json]').find(tr => {
        try { return String(JSON.parse(tr.dataset.json).id) === String(reopen.dataset.id); }
        catch (e) { return false; }
      });
      if (row) {
        openEdit(row);
        fill(editForm, old);
        syncLain(editForm);
      }
    }

    if (f === 'bayar' && bayarModal) {
      fill($('form', bayarModal), old);
      syncBayar();
      openModal(bayarModal);
    }
  }
})();