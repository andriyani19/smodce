document.addEventListener('DOMContentLoaded', () => {
  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  /* ========== Modal ========== */
  const openModal  = id => $('#' + id)?.classList.add('show');
  const closeModal = m  => m?.classList.remove('show');

  $$('[data-open]').forEach(b => b.addEventListener('click', () => openModal(b.dataset.open)));
  $$('[data-close]').forEach(b => b.addEventListener('click', () => closeModal(b.closest('.modal'))));
  $$('.modal').forEach(m => m.addEventListener('click', e => { if (e.target === m) closeModal(m); }));

  /* ========== Dropzone foto ========== */
  $$('.dropzone').forEach(dz => {
    const input = $('input[type=file]', dz);
    const img   = $('.dz-preview', dz);
    const text  = $('.dz-text', dz);

    const show = file => {
      if (!file) return;
      img.src = URL.createObjectURL(file);
      img.hidden = false;
      text.hidden = true;
    };

    input.addEventListener('change', () => show(input.files[0]));
    ['dragenter', 'dragover'].forEach(ev =>
      dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.add('drag'); }));
    ['dragleave', 'drop'].forEach(ev =>
      dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.remove('drag'); }));
    dz.addEventListener('drop', e => {
      input.files = e.dataTransfer.files;
      show(input.files[0]);
    });
  });

  /* ========== Modal edit ========== */
  const editModal = $('#modal-edit');

  const openEdit = btn => {
    if (!editModal) return;
    const f = $('form', editModal);

    f.action = btn.dataset.updateUrl;
    f.elements['_id'].value   = btn.dataset.id;
    f.elements['name'].value  = btn.dataset.name;
    f.elements['role'].value  = btn.dataset.role;
    f.elements['email'].value = btn.dataset.email;
    f.elements['password'].value = '';
    f.elements['password_confirmation'].value = '';
    f.elements['foto'].value = '';

    const img  = $('.dz-preview', editModal);
    const text = $('.dz-text', editModal);
    if (btn.dataset.foto) {
      img.src = btn.dataset.foto;
      img.hidden = false;
      text.hidden = true;
    } else {
      img.hidden = true;
      text.hidden = false;
    }

    editModal.classList.add('show');
  };

  $$('[data-edit]').forEach(b => b.addEventListener('click', () => openEdit(b)));

  /* ========== Pencarian ========== */
  const search = $('#search');
  search?.addEventListener('input', () => {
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

  /* ========== Buka lagi modal jika validasi gagal ========== */
  const cfg = $('#smodce-config');
  if (cfg) {
    const reopen = cfg.dataset.reopen;
    const editId = cfg.dataset.editId;

    if (reopen === 'tambah') openModal('modal-tambah');

    if (reopen === 'edit' && editId) {
      const btn = $(`[data-edit][data-id="${editId}"]`);
      if (btn) {
        openEdit(btn);
        const f = $('form', editModal);
        if (cfg.dataset.oldName)  f.elements['name'].value  = cfg.dataset.oldName;
        if (cfg.dataset.oldRole)  f.elements['role'].value  = cfg.dataset.oldRole;
        if (cfg.dataset.oldEmail) f.elements['email'].value = cfg.dataset.oldEmail;
      }
    }
  }
});