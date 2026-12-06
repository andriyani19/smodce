(function () {
  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  const tgl = $('#a-tanggal');
  if (tgl) {
    tgl.addEventListener('change', () => {
      if (!tgl.value) return;
      window.location.href = tgl.dataset.url + '?jenis=rutin&tanggal=' + encodeURIComponent(tgl.value);
    });
  }

  const keg = $('#a-kegiatan');
  if (keg) {
    keg.addEventListener('change', () => {
      window.location.href = keg.dataset.url + '?jenis=kegiatan&kegiatan=' + encodeURIComponent(keg.value);
    });
  }

  const search = $('#a-search');
  if (search) {
    search.addEventListener('input', () => {
      const q = search.value.toLowerCase().trim();
      let n = 0;
      $$('#a-tbody tr[data-search]').forEach(tr => {
        const ok = tr.dataset.search.includes(q);
        tr.style.display = ok ? '' : 'none';
        if (ok) n++;
      });
      $('#a-count').textContent = n;
    });
  }
})();