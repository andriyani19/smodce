(function () {
  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  const modal = $('#modal-aktivitas');
  if (!modal) return;

  $$('[data-aktivitas]').forEach(b => b.addEventListener('click', () => {
    $('#a-pengurus').textContent  = b.dataset.pengurus  || '-';
    $('#a-waktu').textContent     = b.dataset.waktu     || '-';
    $('#a-deskripsi').textContent = b.dataset.deskripsi || '-';

    const buka = $('#a-buka');
    if (b.dataset.url) {
      buka.href = b.dataset.url;
      buka.hidden = false;
    } else {
      buka.hidden = true;
    }
    modal.classList.add('show');
  }));
})();