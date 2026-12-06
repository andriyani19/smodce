@extends('layouts.public')
@section('title', 'Beranda')

@section('content')

{{-- HERO --}}
<section id="home" class="hero">
    <div class="container hero-grid">
        <div>
            <span class="tag">Komunitas Dance SMAN 1 Ciampea Bogor</span>
            <h1>Kaki gatel denger musik?</h1>
            <p>Kamu di tempat yang tepat. Kami Smanic Modern Dance, tempat anak SMAN 1 Ciampea Bogor menari bareng.</p>
            <div class="hero-btn">
                <a href="#kegiatan" class="btn btn-pink">Lihat Kegiatan</a>
                <a href="#biodata" class="btn btn-blue">Kenali Anggota</a>
            </div>
        </div>
        <div class="hero-art" id="heroArt">
            <div class="shape shape-blue" data-shape="blue">
                <img src="{{ asset('images/dance2.jpg') }}" alt="dance2">
            </div>
            <div class="shape shape-pink front" data-shape="pink">
                <img src="{{ asset('images/dance1.jpg') }}" alt="dance1">
            </div>
        </div>
    </div>
</section>

<section class="counter-band">
    <div class="container counter-grid">
        <div class="count-card"><strong data-count="{{ $anggotas->count() }}">0</strong><span>Anggota</span></div>
        <div class="count-card"><strong data-count="{{ $pengurus->count() }}">0</strong><span>Pengurus</span></div>
        <div class="count-card"><strong data-count="{{ $kegiatans->count() }}">0</strong><span>Kegiatan</span></div>
        <div class="count-card"><strong data-count="{{ $totalDokumentasi }}">0</strong><span>Dokumentasi</span></div>
    </div>
</section>

{{-- ANGGOTA (dinamis, bisa digeser) --}}
<section id="biodata" class="section">
    <div class="container">
        <small class="eyebrow">Biodata</small>
        <h2>Anggota Kami</h2>

        @if ($anggotas->isEmpty())
            <p class="empty">Belum ada anggota yang ditambahkan.</p>
        @else
        <div class="carousel">
            <button type="button" class="car-btn prev" aria-label="Geser kiri">&#8249;</button>

            <div class="member-track" id="memberTrack">
                @foreach ($anggotas as $a)
                    <article class="id-card {{ $loop->even ? 'pink' : 'blue' }}">
                        <div class="id-top"><span>Kartu Anggota</span><b>SMANIC</b></div>
                        <div class="id-body">
                            <div class="id-left">
                                @if ($a->foto_url)
                                    <img src="{{ $a->foto_url }}" alt="{{ $a->nama_panggung }}" class="id-foto">
                                @else
                                    <div class="id-foto ph">{{ strtoupper(mb_substr($a->nama_panggung, 0, 1)) }}</div>
                                @endif
                                <svg class="barcode-svg" data-code="{{ $a->kode }}"></svg>
                                <small class="id-kode">{{ $a->kode }}</small>
                            </div>

                            <div class="id-right">
                                <small>NAMA PANGGUNG</small>
                                <strong class="id-stage">{{ $a->nama_panggung }}</strong>

                                <small>NAMA LENGKAP</small>
                                <p>{{ $a->nama_lengkap }}</p>

                                <div class="id-row">
                                    <div>
                                        <small>TANGGAL LAHIR</small>
                                        <p>{{ $a->tanggal_lahir?->translatedFormat('d F Y') ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <small>ROLE MODEL</small>
                                        <p>
                                            {{ $a->role_model_1 ?: '-' }}
                                            @if ($a->role_model_2)<br>{{ $a->role_model_2 }}@endif
                                        </p>
                                    </div>
                                </div>

                                @if ($a->quotes)
                                    <em class="id-quote">"{{ $a->quotes }}"</em>
                                @endif

                                <div class="id-foot">
                                    <div>
                                        <small>INSTAGRAM</small>
                                        <p>{{ $a->instagram ? '@' . ltrim($a->instagram, '@') : '-' }}</p>
                                    </div>
                                    @if ($a->emoji)
                                        <span class="id-emoji">{{ $a->emoji }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <button type="button" class="car-btn next" aria-label="Geser kanan">&#8250;</button>
        </div>
        @endif
    </div>
</section>

{{-- PENGURUS (dinamis dari database) --}}
<section id="pengurus" class="section alt">
    <div class="container">
        <small class="eyebrow">Pengurus</small>
        <h2>Daftar Pengurus</h2>
        <div class="pengurus-grid">
            @forelse ($pengurus as $p)
                <div class="pengurus-card">
                    @if ($p->foto_url)
                        <img src="{{ $p->foto_url }}" alt="{{ $p->name }}" class="pengurus-foto">
                    @else
                        <div class="pengurus-foto placeholder">{{ strtoupper(substr($p->name, 0, 1)) }}</div>
                    @endif
                    <strong>{{ $p->name }}</strong>
                    <span class="badge role-{{ $p->role }}">{{ $p->role_label }}</span>
                </div>
            @empty
                <p class="empty">Belum ada pengurus yang ditambahkan.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- KEGIATAN (dinamis + filter) --}}
<section id="kegiatan" class="section">
    <div class="container">
        <div class="eq" aria-hidden="true">
            @for ($i = 0; $i < 10; $i++)<i></i>@endfor
        </div>
        <small class="eyebrow">Kegiatan</small>
        <h2>Jejak</h2>

        @if ($kegiatans->isEmpty())
            <p class="empty">Belum ada kegiatan yang ditambahkan.</p>
        @else
            <div class="filter-bar" id="kegiatanFilter">
                <button type="button" class="chip on" data-filter="all">Semua</button>
                @foreach (\App\Models\Kegiatan::KATEGORI as $val => $label)
                    @if ($kegiatans->contains('kategori', $val))
                        <button type="button" class="chip" data-filter="{{ $val }}">{{ $label }}</button>
                    @endif
                @endforeach
            </div>

            <div class="card-grid" id="kegiatanGrid">
                @foreach ($kegiatans as $k)
                    <article class="kegiatan-card" data-kategori="{{ $k->kategori }}">
                        @if ($k->foto_url)
                            <img src="{{ $k->foto_url }}" alt="{{ $k->nama_kegiatan }}" class="kg-foto">
                        @else
                            <div class="kg-foto ph {{ $loop->even ? 'blue' : 'pink' }}">[Foto Kegiatan]</div>
                        @endif
                        <div class="kg-body">
                            <span class="badge kat-{{ $k->kategori }}">{{ $k->kategori_label }}</span>
                            <strong>{{ $k->nama_kegiatan }}</strong>
                            <small>{{ $k->tanggal?->translatedFormat('d F Y') }}</small>
                            @if ($k->deskripsi)
                                <p>{{ \Illuminate\Support\Str::limit($k->deskripsi, 110) }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
            <p class="empty" id="kegiatanEmpty" hidden>Belum ada kegiatan di kategori ini.</p>
        @endif
    </div>
</section>

{{-- DOKUMENTASI (dinamis) --}}
<section id="dokumentasi" class="section alt">
    <div class="container">
        <small class="eyebrow">Dokumentasi</small>
        <h2>Momen Kami</h2>

        @if ($dokumentasis->isEmpty())
            <p class="empty">Belum ada dokumentasi yang ditambahkan.</p>
        @else
            <div class="moment-grid">
                @foreach ($dokumentasis as $d)
                    <figure class="moment-item">
                        <div class="moment {{ $loop->even ? 'blue' : 'pink' }}">
                            @if ($d->is_video)
                                <video src="{{ $d->file_url }}" controls preload="metadata"></video>
                            @else
                                <img src="{{ $d->file_url }}" alt="{{ $d->nama }}" loading="lazy">
                            @endif
                        </div>
                        <figcaption>{{ $d->nama }}</figcaption>
                    </figure>
                @endforeach
            </div>
        @endif
    </div>
</section>

<script>
    (function () {
        const track = document.getElementById('memberTrack');
        if (!track) return;
        const step = () => track.clientWidth * 0.8;
        document.querySelector('.car-btn.prev').onclick = () => track.scrollBy({left: -step(), behavior: 'smooth'});
        document.querySelector('.car-btn.next').onclick = () => track.scrollBy({left: step(), behavior: 'smooth'});
    })();
</script>

<script>
    (function () {
        const bar = document.getElementById('kegiatanFilter');
        if (!bar) return;
        const cards = document.querySelectorAll('#kegiatanGrid .kegiatan-card');
        const empty = document.getElementById('kegiatanEmpty');

        bar.addEventListener('click', function (e) {
            const btn = e.target.closest('.chip');
            if (!btn) return;

            bar.querySelectorAll('.chip').forEach(c => c.classList.remove('on'));
            btn.classList.add('on');

            const f = btn.dataset.filter;
            let shown = 0;
            cards.forEach(c => {
                const ok = f === 'all' || c.dataset.kategori === f;
                c.hidden = !ok;
                if (ok) shown++;
            });
            empty.hidden = shown > 0;
        });
    })();
</script>

<script>
    (function () {
        const art = document.getElementById('heroArt');
        if (!art) return;
        const shapes = art.querySelectorAll('.shape');

        shapes.forEach(s => s.addEventListener('click', () => {
            if (s.classList.contains('front')) return; // klik yang depan: tidak apa-apa
            shapes.forEach(x => x.classList.toggle('front'));
        }));
    })();
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jsbarcode/3.11.6/JsBarcode.all.min.js"></script>
<script>
    window.renderBarcode = function (svg, code) {
        JsBarcode(svg, code, {
            format: 'CODE128', displayValue: false,
            width: 2, height: 40, margin: 0, lineColor: '#2b3a67'
        });
        // supaya melebar mengikuti ukuran CSS
        const w = svg.getAttribute('width'), h = svg.getAttribute('height');
        svg.setAttribute('viewBox', `0 0 ${parseInt(w)} ${parseInt(h)}`);
        svg.setAttribute('preserveAspectRatio', 'none');
        svg.removeAttribute('width');
        svg.removeAttribute('height');
    };

    document.querySelectorAll('.barcode-svg').forEach(el => renderBarcode(el, el.dataset.code));
</script>

<script>
(function () {
    const cards = document.querySelectorAll('#memberTrack .id-card');
    let overlay = null;

    const close = () => {
        if (!overlay) return;
        overlay.remove(); overlay = null;
        document.body.style.overflow = '';
    };

    const el = (cls, txt, tag = 'div') => {
        const d = document.createElement(tag);
        d.className = cls;
        if (txt !== undefined) d.textContent = txt;
        return d;
    };

    const open = card => {
        close();
        const color = card.classList.contains('pink') ? 'pink' : 'blue';
        const big = card.cloneNode(true);
        big.classList.remove('reveal', 'in');
        big.style.cssText = '';

        const quote   = card.querySelector('.id-quote')?.textContent.trim().replace(/^"|"$/g, '');
        const ig      = card.querySelector('.id-foot p')?.textContent.trim();
        const lengkap = card.querySelector('.id-right > p')?.textContent.trim() || '';

        /* ===== sisi belakang: quotes, nama lengkap, instagram ===== */
        const back = el('flip-back ' + color);
        const main = el('fb-main');
        main.append(
            el('fb-qmark', '“'),
            el('fb-quote', quote || 'Belum ada quotes'),
            el('fb-name', '— ' + lengkap)
        );
        if (ig && ig !== '-') main.appendChild(el('fb-ig', ig));
        back.appendChild(main);

        /* ===== susun kartu ===== */
        const front = el('flip-front'); front.appendChild(big);
        const inner = el('flip-inner'); inner.append(front, back);
        const wrap  = el('flip-wrap');  wrap.appendChild(inner);

        overlay = el('card-overlay');
        overlay.append(wrap, el('card-hint', 'Klik kartu untuk membalik · klik di luar kartu untuk kembali'));
        overlay.addEventListener('click', e => {
            if (e.target.closest('.flip-wrap')) inner.classList.toggle('flipped');
            else close();
        });

        document.body.appendChild(overlay);
        document.body.style.overflow = 'hidden';
    };

    cards.forEach(c => c.addEventListener('click', () => open(c)));
    addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
})();
</script>

<script>
(function () {
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* 1. Muncul saat scroll */
    if (!reduce) {
        const io = new IntersectionObserver(es => es.forEach(e => {
            if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
        }), { threshold: .15 });

        document.querySelectorAll(
            '.section h2,.section .eyebrow,.id-card,.pengurus-card,.kegiatan-card,.moment-item'
        ).forEach((el, i) => {
            el.classList.add('reveal');
            el.style.setProperty('--d', (i % 4) * 0.08 + 's');
            io.observe(el);
        });
    }

    /* 2. Hitungan naik saat terlihat */
    const nums = document.querySelectorAll('[data-count]');
    const run = el => {
        const target = +el.dataset.count;
        if (reduce || target === 0) { el.textContent = target; return; }
        const t0 = performance.now(), dur = 1400;
        const tick = t => {
            const p = Math.min((t - t0) / dur, 1);
            el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };
    const io = new IntersectionObserver(es => es.forEach(e => {
        if (e.isIntersecting) { run(e.target); io.unobserve(e.target); }
    }), { threshold: .6 });
    nums.forEach(n => io.observe(n));

    if (reduce) return;

    /* 4. Konfeti saat klik tombol hero */
    const colors = ['#f4a0be', '#c2d6f5', '#4a7abf', '#2b3a67', '#f9c6d6', '#fff3c4'];
    document.querySelectorAll('.hero-btn .btn').forEach(btn =>
        btn.addEventListener('click', () => {
            const r = btn.getBoundingClientRect();
            const cx = r.left + r.width / 2, cy = r.top + r.height / 2;
            for (let i = 0; i < 32; i++) {
                const c = document.createElement('span');
                c.className = 'confetti';
                c.style.left = cx + 'px'; c.style.top = cy + 'px';
                c.style.background = colors[i % colors.length];
                document.body.appendChild(c);
                const a = Math.random() * Math.PI * 2, d = 70 + Math.random() * 110;
                c.animate([
                    { transform: 'translate(0,0) rotate(0)', opacity: 1 },
                    { transform: `translate(${Math.cos(a) * d}px,${Math.sin(a) * d + 60}px) rotate(${Math.random() * 720}deg)`, opacity: 0 }
                ], { duration: 900 + Math.random() * 500, easing: 'cubic-bezier(.2,.7,.3,1)' }).onfinish = () => c.remove();
            }
        }));
})();
</script>

<script>
(function () {
    const track = document.getElementById('memberTrack');
    if (!track) return;
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const cards = () => track.querySelectorAll('.id-card');
    let hover = false, idx = 0;

    const pause = () => hover = true;
    const resume = () => hover = false;
    track.addEventListener('mouseenter', pause);
    track.addEventListener('mouseleave', resume);
    track.addEventListener('touchstart', pause, { passive: true });
    track.addEventListener('touchend', () => setTimeout(resume, 4000), { passive: true });

    // sinkronkan posisi saat pengguna menggeser manual / pakai panah
    track.addEventListener('scroll', () => {
        const w = cards()[0].offsetWidth + 20;
        idx = Math.round(track.scrollLeft / w);
    }, { passive: true });

    setInterval(() => {
        if (hover || document.querySelector('.card-overlay') || document.hidden) return;

        const list = cards();
        const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;

        if (atEnd) {
            track.scrollTo({ left: 0, behavior: 'smooth' });
            idx = 0;
        } else {
            idx = Math.min(idx + 1, list.length - 1);
            track.scrollTo({ left: list[idx].offsetLeft - list[0].offsetLeft, behavior: 'smooth' });
        }
    }, 3500);
})();
</script>

<script>
(function () {
    const h1 = document.querySelector('.hero h1');
    const p  = document.querySelector('.hero p');
    if (!h1 || !p) return;
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const full = p.textContent.trim();
    p.style.minHeight = p.offsetHeight + 'px';   // cegah layout loncat saat mengetik

    let timer = null;
    const start = () => {
        clearInterval(timer);
        p.textContent = '';
        p.classList.add('typing');
        let i = 0;
        timer = setInterval(() => {
            p.textContent = full.slice(0, ++i);
            if (i >= full.length) {
                clearInterval(timer);
                p.classList.remove('typing');
            }
        }, 35);   // makin kecil makin cepat
    };

    start();                                          // ketik pertama kali
    h1.addEventListener('animationiteration', start); // ketik ulang tiap headline muncul lagi
})();
</script>

@push('scripts')
<script src="{{ asset('js/public/home-motion.js') }}"></script>
@endpush

@endsection