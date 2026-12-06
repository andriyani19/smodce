(function () {
  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  /* ============ FILTER & PENCARIAN ============ */
  const kat = $('#kg-kategori'), cari = $('#kg-search'), hitung = $('#kg-count');

  const terapkan = () => {
    const q = (cari.value || '').toLowerCase().trim();
    let n = 0;
    $$('#kg-tbody tr[data-search]').forEach(tr => {
      const ok = tr.dataset.search.includes(q) && (!kat.value || tr.dataset.kategori === kat.value);
      tr.style.display = ok ? '' : 'none';
      if (ok) n++;
    });
    hitung.textContent = n;
  };
  kat.addEventListener('change', terapkan);
  cari.addEventListener('input', terapkan);

  /* ============ DETAIL ============ */
  const modal = $('#modal-kegiatan');
  const STATUS = { hadir: 'Hadir', izin: 'Izin', sakit: 'Sakit', alpa: 'Alpa' };

  $$('[data-kegiatan]').forEach(b => b.addEventListener('click', () => {
    const d = JSON.parse(b.closest('tr').dataset.json);

    $('#g-nama').textContent = d.nama_kegiatan;
    $('#g-tgl').textContent  = d.tanggal_fmt || '-';
    $('#g-desk').textContent = d.deskripsi || 'Belum ada deskripsi.';

    const k = $('#g-kat');
    k.textContent = d.kategori_label;
    k.className = 'badge kat-' + d.kategori;

    const img = $('#g-foto'), ph = $('#g-foto-ph');
    if (d.foto_url) { img.src = d.foto_url; img.hidden = false; ph.hidden = true; }
    else { img.hidden = true; ph.hidden = false; }

    const box = $('#g-hadir');
    box.innerHTML = '';
    Object.keys(STATUS).forEach(s => {
      const c = document.createElement('span');
      c.className = 'chip c-' + s;
      c.textContent = STATUS[s] + ' [' + (d.kehadiran[s] || 0) + ']';
      box.appendChild(c);
    });

    modal.classList.add('show');
  }));
})();