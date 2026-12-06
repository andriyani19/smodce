(function () {
  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  /* ============ SIDEBAR (hamburger) ============ */
  try {
    if (localStorage.getItem('sidebar') === 'collapsed') {
      document.body.classList.add('sidebar-collapsed');
    }
  } catch (e) {}

  const menuBtn = $('#menuBtn');
  const isMobile = () => matchMedia('(max-width: 860px)').matches;

  if (menuBtn) {
    menuBtn.addEventListener('click', () => {
      if (isMobile()) {
        document.body.classList.toggle('sidebar-open');
        return;
      }
      const collapsed = document.body.classList.toggle('sidebar-collapsed');
      try { localStorage.setItem('sidebar', collapsed ? 'collapsed' : 'open'); } catch (e) {}
    });
  }

  // HP: klik di luar sidebar menutup laci
  document.addEventListener('click', e => {
    if (!document.body.classList.contains('sidebar-open')) return;
    if (e.target.closest('#sidebar') || e.target.closest('#menuBtn')) return;
    document.body.classList.remove('sidebar-open');
  });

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

  /* ============ DROPZONE FOTO ============ */
  const setPreview = (dz, url) => {
    const img = $('.dz-preview', dz);
    const txt = $('.dz-text', dz);
    if (url) {
      img.src = url;
      img.hidden = false;
      txt.hidden = true;
    } else {
      img.removeAttribute('src');
      img.hidden = true;
      txt.hidden = false;
    }
  };

  $$('.dropzone').forEach(dz => {
    const input = $('input[type=file]', dz);

    input.addEventListener('change', () => {
      if (input.files[0]) setPreview(dz, URL.createObjectURL(input.files[0]));
    });

    ['dragenter', 'dragover'].forEach(ev =>
      dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.add('drag'); }));
    ['dragleave', 'drop'].forEach(ev =>
      dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.remove('drag'); }));

    dz.addEventListener('drop', e => {
      if (e.dataTransfer.files.length) {
        input.files = e.dataTransfer.files;
        setPreview(dz, URL.createObjectURL(input.files[0]));
      }
    });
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

  /* ============ EDIT ============ */
  const editModal = $('#modal-edit');
  const editForm  = editModal ? $('form', editModal) : null;

  const openEdit = tr => {
    if (!editForm) return;
    const d = JSON.parse(tr.dataset.json);

    editForm.action = tr.dataset.updateUrl;
    editForm.querySelector('[name="_id"]').value = d.id;
    fill(editForm, d);
    editForm.querySelector('[name="foto"]').value = '';
    setPreview($('.dropzone', editForm), d.foto_url);

    openModal(editModal);
  };

  $$('[data-edit]').forEach(b =>
    b.addEventListener('click', () => openEdit(b.closest('tr'))));

  /* ============ DETAIL (KARTU) ============ */
  const detailModal = $('#modal-detail');
  let currentRow = null;

  const text = (id, value) => { $('#' + id).textContent = value || '-'; };

  const openDetail = tr => {
    if (!detailModal) return;
    currentRow = tr;
    const d = JSON.parse(tr.dataset.json);

    text('d-panggung', d.nama_panggung);
    text('d-lengkap', d.nama_lengkap);
    text('d-lahir', d.tanggal_lahir_fmt);
    text('d-role', [d.role_model_1, d.role_model_2].filter(Boolean).join(', '));
    text('d-quotes', d.quotes ? '“' + d.quotes + '”' : '');
    text('d-ig', d.instagram ? '@' + d.instagram : '');
    text('d-kode', d.kode);
    $('#d-emoji').textContent = d.emoji || '✨';
    const bc = $('#d-barcode');
    if (bc && window.renderBarcode && d.kode) renderBarcode(bc, d.kode);

    const img = $('#d-foto'), ph = $('#d-foto-ph');
    if (d.foto_url) {
      img.src = d.foto_url;
      img.hidden = false;
      ph.hidden = true;
    } else {
      img.hidden = true;
      ph.hidden = false;
    }

    openModal(detailModal);
  };

  $$('[data-detail]').forEach(b =>
    b.addEventListener('click', () => openDetail(b.closest('tr'))));

  const ubahBtn = $('#d-ubah');
  if (ubahBtn) {
    ubahBtn.addEventListener('click', () => {
      closeModal(detailModal);
      if (currentRow) openEdit(currentRow);
    });
  }

  /* ============ PENCARIAN ============ */
  const search = $('#search');
  if (search) {
    search.addEventListener('input', () => {
      const q = search.value.toLowerCase().trim();
      let n = 0;
      $$('#tbody tr[data-search]').forEach(tr => {
        const ok = tr.dataset.search.includes(q);
        tr.style.display = ok ? '' : 'none';
        if (ok) n++;
      });
      const count = $('#count');
      if (count) count.textContent = n;
    });
  }

  /* ============ BUKA LAGI MODAL JIKA VALIDASI GAGAL ============ */
  const reopen = $('#reopen');
  if (reopen) {
    let old = {};
    try { old = JSON.parse(reopen.dataset.old || '{}'); } catch (e) {}

    if (reopen.dataset.form === 'tambah') {
      const form = $('form', $('#modal-tambah'));
      fill(form, old);
      openModal($('#modal-tambah'));
    }

    if (reopen.dataset.form === 'edit') {
      const row = $$('#tbody tr[data-json]').find(tr => {
        try { return String(JSON.parse(tr.dataset.json).id) === String(reopen.dataset.id); }
        catch (e) { return false; }
      });
      if (row) {
        openEdit(row);
        fill(editForm, old);
      }
    }
  }
})();