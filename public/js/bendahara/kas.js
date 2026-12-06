(function () {
  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const rp = n => 'Rp' + Number(n || 0).toLocaleString('id-ID');
  const openModal = m => m && m.classList.add('show');

  const dataEl = $('#kas-data');
  if (!dataEl) return;

  let DATA = {};
  try { DATA = JSON.parse(dataEl.dataset.json || '{}'); } catch (e) {}
  const TARIF = Number(dataEl.dataset.tarif || 0);

  /* ============ FILTER TANGGAL ============ */
  const tgl = $('#k-tanggal');
  if (tgl) {
    tgl.addEventListener('change', () => {
      if (tgl.value) location.href = tgl.dataset.url + '?tanggal=' + tgl.value;
    });
  }

  /* ============ PENCARIAN ============ */
  const search = $('#k-search');
  if (search) {
    search.addEventListener('input', () => {
      const q = search.value.toLowerCase().trim();
      $$('#k-tbody tr[data-search]').forEach(tr => {
        tr.style.display = tr.dataset.search.includes(q) ? '' : 'none';
      });
    });
  }

  /* ============ MODAL CATAT PEMBAYARAN ============ */
  const cModal = $('#modal-catat');
  const cSel   = $('#c-anggota');
  const cList  = $('#c-list');
  const cTotal = $('#c-total');
  const cInfo  = $('#c-info');

  const cSync = () => {
    const n = $$('input:checked', cList).length;
    cTotal.value = rp(n * TARIF);
    cInfo.textContent = cSel.value ? n + ' dipilih' : 'Pilih anggota dulu';
  };

  const cRender = (id, preset = []) => {
    cList.innerHTML = '';
    const d = DATA[id];
    if (d) {
      const chosen = preset.map(String);
      d.pertemuan.forEach(p => {
        const label = document.createElement('label');
        label.className = 'peserta-item';
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.name = 'pertemuan_ids[]';
        input.value = p.id;
        input.checked = chosen.includes(String(p.id));
        const span = document.createElement('span');
        span.textContent = p.label;
        label.append(input, span);
        cList.appendChild(label);
      });
    }
    cSync();
  };

  cSel.addEventListener('change', () => cRender(cSel.value));
  cList.addEventListener('change', cSync);
  $('#c-all').addEventListener('click', () => { $$('input', cList).forEach(i => i.checked = true); cSync(); });
  $('#c-none').addEventListener('click', () => { $$('input', cList).forEach(i => i.checked = false); cSync(); });

  /* ============ MODAL TUNGGAKAN ============ */
  const tModal  = $('#modal-tunggakan');
  const tForm   = $('#form-tunggakan');
  const tSel    = $('#t-anggota');
  const tBelum  = $('#t-belum');
  const tTotal  = $('#t-total');
  const tJumlah = $('#t-jumlah');

  const tSync = () => {
    const d = DATA[tSel.value];
    tBelum.textContent = (d ? d.belum : 0) + ' Pertemuan';
    tTotal.textContent = rp(d ? d.total : 0);
    if (d) {
      tJumlah.max = d.total;
      tJumlah.value = d.total;
    } else {
      tJumlah.removeAttribute('max');
      tJumlah.value = '';
    }
  };

  tSel.addEventListener('change', tSync);

  $$('[data-tunggak]').forEach(b => b.addEventListener('click', () => {
    tSel.value = b.dataset.anggota;
    tSync();
    openModal(tModal);
  }));

  /* ============ IKON PENSIL ============ */
  $$('[data-kas-edit]').forEach(b => b.addEventListener('click', () => {
    if (b.dataset.status === 'lunas') {
      const f = $('#form-ubah');
      f.action = b.dataset.updateUrl;
      $('#form-batal').action = b.dataset.batalUrl;
      $('[name="tanggal"]', f).value = b.dataset.tanggal || '';
      $('[name="keterangan"]', f).value = b.dataset.catatan || '';
      $('#u-info').textContent = b.dataset.nama + ' · pertemuan ' + b.dataset.label;
      openModal($('#modal-ubah'));
    } else {
      cSel.value = b.dataset.anggota;
      cRender(b.dataset.anggota, [b.dataset.pertemuan]);
      openModal(cModal);
    }
  }));

  /* ============ BUKA LAGI MODAL JIKA VALIDASI GAGAL ============ */
  const re = $('#kas-reopen');
  if (re) {
    let old = {};
    try { old = JSON.parse(re.dataset.old || '{}'); } catch (e) {}

    if (re.dataset.form === 'catat') {
      cSel.value = old.anggota_id || '';
      if (old.tanggal) $('[name="tanggal"]', $('form', cModal)).value = old.tanggal;
      cRender(cSel.value, old.pertemuan_ids || []);
      openModal(cModal);
    }

    if (re.dataset.form === 'tunggakan') {
      tSel.value = old.anggota_id || '';
      tSync();
      if (old.tanggal) $('[name="tanggal"]', tForm).value = old.tanggal;
      if (old.jumlah) tJumlah.value = old.jumlah;
      $('[name="keterangan"]', tForm).value = old.keterangan || '';
      openModal(tModal);
    }
  }
})();