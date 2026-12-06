(function () {
  if (!window.gsap || !window.ScrollTrigger) return;
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  gsap.registerPlugin(ScrollTrigger);
  const CLEAR = 'transform,opacity';

  /* ============ INTRO HERO ============ */
  gsap.timeline({ defaults: { ease: 'power3.out' } })
    .from('.navbar', { y: -70, opacity: 0, duration: .7, clearProps: CLEAR })
    .from('.hero .tag', { y: 30, opacity: 0, duration: .6, clearProps: CLEAR }, '-=.3')
    .from('.hero h1', { y: 50, opacity: 0, duration: .8, clearProps: CLEAR }, '-=.4')
    .from('.hero p', { y: 30, opacity: 0, duration: .6, clearProps: CLEAR }, '-=.5')
    .from('.hero-btn .btn', { y: 24, opacity: 0, scale: .9, stagger: .12, duration: .5,
      ease: 'back.out(2)', clearProps: CLEAR }, '-=.4')
    .from('.hero-art', { scale: .85, opacity: 0, rotate: -3, duration: 1, ease: 'power4.out',
      clearProps: CLEAR }, '-=.9');

  /* ============ PROGRESS BAR SCROLL ============ */
  const bar = document.createElement('div');
  bar.className = 'scroll-progress';
  document.body.appendChild(bar);
  gsap.to(bar, { scaleX: 1, ease: 'none',
    scrollTrigger: { trigger: document.documentElement, start: 'top top', end: 'bottom bottom', scrub: .2 } });

  /* ============ JUDUL TIAP SECTION ============ */
  gsap.utils.toArray('.section').forEach(sec => {
    const head = sec.querySelectorAll('.eyebrow, h2');
    if (!head.length) return;
    gsap.from(head, { y: 40, opacity: 0, duration: .8, stagger: .12, ease: 'power3.out',
      clearProps: CLEAR, scrollTrigger: { trigger: sec, start: 'top 80%', once: true } });
  });

  /* ============ ISI TIAP SECTION ============ */
  const reveal = (items, trigger, vars = {}) => {
    if (!document.querySelector(items) || !document.querySelector(trigger)) return;
    gsap.from(items, Object.assign({
      y: 50, opacity: 0, duration: .8, stagger: .12, ease: 'power3.out', clearProps: CLEAR,
      scrollTrigger: { trigger, start: 'top 85%', once: true }
    }, vars));
  };

  reveal('.count-card', '.counter-grid', { scale: .9, ease: 'back.out(1.6)' });
  reveal('#memberTrack .id-card', '#memberTrack', { y: 0, x: 80 });
  reveal('.pengurus-card', '.pengurus-grid', { scale: .92 });
  reveal('.kegiatan-card', '#kegiatanGrid');
  reveal('.moment-item', '.moment-grid', { scale: .94 });

  if (document.querySelector('.eq')) {
    gsap.from('.eq i', { scaleY: 0, transformOrigin: 'bottom', stagger: .05, duration: .6,
      ease: 'back.out(2)', scrollTrigger: { trigger: '.eq', start: 'top 90%', once: true } });
  }

  gsap.from('.footer-inner', { y: 30, opacity: 0, duration: .7, clearProps: CLEAR,
    scrollTrigger: { trigger: '.footer', start: 'top 98%', once: true } });

  /* ============ FILTER KEGIATAN: kartu muncul lagi ============ */
  const filter = document.getElementById('kegiatanFilter');
  if (filter) {
    filter.addEventListener('click', e => {
      if (!e.target.closest('.chip')) return;
      requestAnimationFrame(() => {
        const shown = [...document.querySelectorAll('#kegiatanGrid .kegiatan-card')].filter(c => !c.hidden);
        gsap.fromTo(shown, { opacity: 0, y: 24, scale: .95 },
          { opacity: 1, y: 0, scale: 1, stagger: .06, duration: .45, ease: 'back.out(1.6)',
            overwrite: true, clearProps: CLEAR });
        ScrollTrigger.refresh();
      });
    });
  }

  /* ============ TOMBOL HERO MAGNETIK ============ */
  if (matchMedia('(pointer: fine)').matches) {
    document.querySelectorAll('.hero-btn .btn').forEach(btn => {
      btn.addEventListener('pointermove', e => {
        const r = btn.getBoundingClientRect();
        const dx = e.clientX - (r.left + r.width / 2);
        const dy = e.clientY - (r.top + r.height / 2);
        gsap.to(btn, { x: dx * .3, y: dy * .4, scale: 1.06, duration: .3, ease: 'power2.out' });
      });
      btn.addEventListener('pointerleave', () => {
        gsap.to(btn, { x: 0, y: 0, scale: 1, duration: .6, ease: 'elastic.out(1, .4)' });
      });
    });
  }

  addEventListener('load', () => ScrollTrigger.refresh());
})();