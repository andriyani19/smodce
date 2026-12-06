(function () {
  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  if (!$('#k-tbody')) return;

  const openModal  = m => m && m.classList.add('show');
  const closeModal = m => m && m.classList.remove('show');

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

  const fill = (form, data) => {
    Object.keys(data).forEach(key => {
      const el = form.querySelector('[name="' + key + '"]');
      if (el && el.type !== 'file' && el.type !== 'hidden') {
        el.value = data[key] == null ? '' : data[key];
      }
    });
  };

  /* ============ KATEGORI "LAINNYA" ============ */
  const toggleLain = form => {
    const sel   = form.querySelector('[name="kategori"]');
    const wrap  = $('.kat-lain', form);
    const input = form.querySelector('[name="kategori_lain"]');
    const show  = sel.value === 'lainnya';

    wrap.hidden = !show;
    input.required = show;
    if (!show) input.value = '';
  };

  const tambahModal = $('#modal-keg-tambah');
  const editModal   = $('#modal-keg-edit');
  const detailModal = $('#modal-keg-detail');
  const tambahForm  = $('form', tambahModal);
  const editForm    = $('form', editModal);

  [tambahForm, editForm].forEach(form => {
    form.querySelector('[name="kategori"]').addEventListener('change', () => toggleLain(form));
    toggleLain(form);
  });

  // toggleLain mengosongkan teks jika bukan "lainnya", jadi isi ulang untuk kategori lainnya
  const setLain = (form, d) => {
    toggleLain(form);
    if (d.kategori === 'lainnya') {
      form.querySelector('[name="kategori_lain"]').value = d.kategori_lain || '';
    }
  };

  /* ============ PESERTA ============ */
  const setPeserta = (form, ids) => {
    const set = (ids || []).map(String);
    form.querySelectorAll('[name="peserta[]"]').forEach(c => {
      c.checked = set.includes(c.value);
    });
  };

  [tambahForm, editForm].forEach(form => {
    const all  = form.querySelector('[data-peserta-all]');
    const none = form.querySelector('[data-peserta-none]');

    if (all) {
      all.addEventListener('click', () =>
        form.querySelectorAll('[name="peserta[]"]').forEach(c => { c.checked = true; }));
    }
    if (none) {
      none.addEventListener('click', () =>
        form.querySelectorAll('[name="peserta[]"]').forEach(c => { c.checked = false; }));
    }
  });

  /* ============ EDIT ============ */
  const openEdit = tr => {
    const d = JSON.parse(tr.dataset.json);

    editForm.action = tr.dataset.updateUrl;
    editForm.querySelector('[name="_id"]').value = d.id;
    fill(editForm, d);
    editForm.querySelector('[name="foto"]').value = '';
    setPreview($('.dropzone', editForm), d.foto_url);
    setLain(editForm, d);
    setPeserta(editForm, d.peserta_ids);

    openModal(editModal);
  };

  $$('[data-k-edit]').forEach(b =>
    b.addEventListener('click', () => openEdit(b.closest('tr'))));

  /* ============ DETAIL ============ */
  let currentRow = null;

  const setText = (id, value) => { $('#' + id).textContent = value || '-'; };

  const openDetail = tr => {
    currentRow = tr;
    const d = JSON.parse(tr.dataset.json);

    setText('kd-nama', d.nama_kegiatan);
    setText('kd-tgl', d.tanggal_fmt);
    setText('kd-desk', d.deskripsi);

    const kat = $('#kd-kat');
    kat.textContent = d.kategori_label;
    kat.className = 'badge kat-' + d.kategori;

    const img = $('#kd-foto'), ph = $('#kd-foto-ph');
    if (d.foto_url) {
      img.src = d.foto_url;
      img.hidden = false;
      ph.hidden = true;
    } else {
      img.hidden = true;
      ph.hidden = false;
    }

    // Kehadiran dari data absensi
    const kh = d.kehadiran || {};
    ['hadir', 'izin', 'sakit', 'alpa'].forEach(s => {
      const el = $('#kd-' + s);
      if (el) el.textContent = kh[s] || 0;
    });

    openModal(detailModal);
  };

  $$('[data-k-detail]').forEach(b =>
    b.addEventListener('click', () => openDetail(b.closest('tr'))));

  $('#kd-ubah').addEventListener('click', () => {
    closeModal(detailModal);
    if (currentRow) openEdit(currentRow);
  });

  /* ============ FILTER + PENCARIAN ============ */
  const search = $('#k-search');
  const filter = $('#k-filter');

  const applyFilter = () => {
    const q = search.value.toLowerCase().trim();
    const k = filter.value;
    let n = 0;

    $$('#k-tbody tr[data-search]').forEach(tr => {
      const ok = tr.dataset.search.includes(q) && (!k || tr.dataset.kategori === k);
      tr.style.display = ok ? '' : 'none';
      if (ok) n++;
    });

    $('#k-count').textContent = n;
  };

  search.addEventListener('input', applyFilter);
  filter.addEventListener('change', applyFilter);

  /* ============ BUKA LAGI MODAL JIKA VALIDASI GAGAL ============ */
  const reopen = $('#k-reopen');
  if (reopen) {
    let old = {};
    try { old = JSON.parse(reopen.dataset.old || '{}'); } catch (e) {}

    if (reopen.dataset.form === 'tambah') {
      fill(tambahForm, old);
      setLain(tambahForm, old);
      setPeserta(tambahForm, old.peserta);
      openModal(tambahModal);
    }

    if (reopen.dataset.form === 'edit') {
      const row = $$('#k-tbody tr[data-json]').find(tr => {
        try { return String(JSON.parse(tr.dataset.json).id) === String(reopen.dataset.id); }
        catch (e) { return false; }
      });
      if (row) {
        openEdit(row);
        fill(editForm, old);
        setLain(editForm, old);
        setPeserta(editForm, old.peserta);
      }
    }
  }
})();