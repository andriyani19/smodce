(function () {
  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const open  = m => m && m.classList.add('show');
  const close = m => m && m.classList.remove('show');

  const lihat = $('#modal-lihat');
  const ubah  = $('#modal-ubah-pengurus');
  const form  = $('#form-ubah-pengurus');
  let current = null;

  const openUbah = tr => {
    current = tr;
    const d = tr.dataset;
    form.action = d.updateUrl;
    $('[name="_id"]', form).value = d.id;
    $('#e-nama').textContent = d.nama;
    $('[name="email"]', form).value = d.email;

    const role = $('#e-role');
    role.value = d.role;
    role.disabled = d.self === '1';
    $('#e-self').hidden = d.self !== '1';

    /* checkbox reset password: kosongkan tiap dibuka, sembunyikan untuk akun sendiri */
    const reset = $('#e-reset');
    if (reset) reset.checked = false;
    const resetWrap = $('#e-reset-wrap');
    if (resetWrap) resetWrap.hidden = d.self === '1';
    const resetLabel = $('#e-reset-label');
    if (resetLabel) {
      resetLabel.textContent = d.punyaAnggota === '1'
        ? 'Reset password ke tanggal lahir (diminta ganti saat login berikutnya)'
        : 'Reset password (dibuatkan password sementara baru, diminta ganti saat login berikutnya)';
    }

    open(ubah);
  };

  $$('[data-lihat]').forEach(b => b.addEventListener('click', () => {
    const tr = b.closest('tr'), d = tr.dataset;
    current = tr;
    $('#l-nama').textContent    = d.nama;
    $('#l-jabatan').textContent = d.jabatan;
    $('#l-email').textContent   = d.email;
    const st = $('#l-status');
    st.textContent = d.status;
    st.className = 'badge ' + (d.status === 'Aktif' ? 'status-aktif' : 'status-baru');
    $('#l-ubah').hidden = d.bisa !== '1';
    open(lihat);
  }));

  $$('[data-ubah]').forEach(b => b.addEventListener('click', () => openUbah(b.closest('tr'))));

  $('#l-ubah').addEventListener('click', () => {
    close(lihat);
    if (current) openUbah(current);
  });

  /* buka lagi modal bila validasi gagal */
  const re = $('#p-reopen');
  if (re && re.dataset.form) {
    let old = {};
    try { old = JSON.parse(re.dataset.old || '{}'); } catch (e) {}

    if (re.dataset.form === 'tambah') {
      open($('#modal-tambah-pengurus'));
    }
    if (re.dataset.form === 'ubah') {
      const row = $$('#tbody tr[data-id]').find(tr => tr.dataset.id === String(re.dataset.id));
      if (row) {
        openUbah(row);
        if (old.email) $('[name="email"]', form).value = old.email;
        if (old.role && !$('#e-role').disabled) $('#e-role').value = old.role;
      }
    }
  }
})();