(function () {
  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  if (!$('#d-grid')) return;

  const openModal = m => m && m.classList.add('show');

  const tambahModal = $('#modal-d-tambah');
  const editModal   = $('#modal-d-edit');
  const viewModal   = $('#modal-d-view');
  const tambahForm  = $('form', tambahModal);
  const editForm    = $('form', editModal);

  /* ============ PREVIEW DI KOTAK UPLOAD ============ */
  const setPreview = (zone, url, tipe) => {
    const img = $('.mz-img', zone);
    const vid = $('.mz-video', zone);
    const txt = $('.mz-text', zone);

    img.hidden = true;
    vid.hidden = true;
    img.removeAttribute('src');
    vid.removeAttribute('src');
    txt.hidden = false;

    if (!url) return;

    txt.hidden = true;
    if (tipe === 'video') {
      vid.src = url;
      vid.hidden = false;
    } else {
      img.src = url;
      img.hidden = false;
    }
  };

  $$('.mediazone').forEach(zone => {
    const input = $('input[type=file]', zone);

    const show = file => {
      if (!file) return;
      const tipe = file.type.startsWith('video/') ? 'video' : 'foto';
      setPreview(zone, URL.createObjectURL(file), tipe);
    };

    input.addEventListener('change', () => show(input.files[0]));

    ['dragenter', 'dragover'].forEach(ev =>
      zone.addEventListener(ev, e => { e.preventDefault(); zone.classList.add('drag'); }));
    ['dragleave', 'drop'].forEach(ev =>
      zone.addEventListener(ev, e => { e.preventDefault(); zone.classList.remove('drag'); }));

    zone.addEventListener('drop', e => {
      if (e.dataTransfer.files.length) {
        input.files = e.dataTransfer.files;
        show(input.files[0]);
      }
    });
  });

  /* ============ EDIT ============ */
  const openEdit = item => {
    const d = JSON.parse(item.dataset.json);

    editForm.action = item.dataset.updateUrl;
    editForm.querySelector('[name="_id"]').value  = d.id;
    editForm.querySelector('[name="nama"]').value = d.nama;
    editForm.querySelector('[name="file"]').value = '';
    setPreview($('.mediazone', editForm), d.file_url, d.tipe);

    openModal(editModal);
  };

  $$('[data-d-edit]').forEach(b =>
    b.addEventListener('click', () => openEdit(b.closest('.gitem'))));

  /* ============ PRATINJAU ============ */
  const vBody  = $('#dv-body');
  const vTitle = $('#dv-nama');

  const openView = item => {
    const d = JSON.parse(item.dataset.json);
    vTitle.textContent = d.nama;
    vBody.innerHTML = '';

    let el;
    if (d.tipe === 'video') {
      el = document.createElement('video');
      el.controls = true;
    } else {
      el = document.createElement('img');
      el.alt = d.nama;
    }
    el.src = d.file_url;
    vBody.appendChild(el);

    openModal(viewModal);
  };

  $$('[data-d-view]').forEach(b =>
    b.addEventListener('click', () => openView(b.closest('.gitem'))));

  // Saat pratinjau ditutup, kosongkan isinya supaya video berhenti
  new MutationObserver(() => {
    if (!viewModal.classList.contains('show')) vBody.innerHTML = '';
  }).observe(viewModal, { attributes: true, attributeFilter: ['class'] });

  /* ============ FILTER BULAN + PENCARIAN ============ */
  const search = $('#d-search');
  const filter = $('#d-filter');

  const applyFilter = () => {
    const q = search.value.toLowerCase().trim();
    const b = filter.value;
    let n = 0;

    $$('#d-grid .gitem').forEach(it => {
      const ok = it.dataset.search.includes(q) && (!b || it.dataset.bulan === b);
      it.style.display = ok ? '' : 'none';
      if (ok) n++;
    });

    $('#d-count').textContent = n;
    const empty = $('#d-empty');
    if (empty && $$('#d-grid .gitem').length) {
      empty.hidden = n > 0;
      empty.textContent = 'Tidak ada dokumentasi yang cocok.';
    }
  };

  search.addEventListener('input', applyFilter);
  filter.addEventListener('change', applyFilter);

  /* ============ BUKA LAGI MODAL JIKA VALIDASI GAGAL ============ */
  const reopen = $('#d-reopen');
  if (reopen) {
    if (reopen.dataset.form === 'tambah') {
      tambahForm.querySelector('[name="nama"]').value = reopen.dataset.nama || '';
      openModal(tambahModal);
    }

    if (reopen.dataset.form === 'edit') {
      const item = $$('#d-grid .gitem').find(it => {
        try { return String(JSON.parse(it.dataset.json).id) === String(reopen.dataset.id); }
        catch (e) { return false; }
      });
      if (item) {
        openEdit(item);
        editForm.querySelector('[name="nama"]').value = reopen.dataset.nama || '';
      }
    }
  }
})();