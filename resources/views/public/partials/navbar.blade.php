<header class="navbar">
    <div class="container">
        <a href="{{ route('home') }}" class="logo">SMODCE</a>

        <button type="button" class="nav-toggle" id="navToggle" aria-label="Buka menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <ul class="nav-links" id="navLinks">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#biodata">Biodata</a></li>
            <li><a href="#pengurus">Pengurus</a></li>
            <li><a href="#kegiatan">Kegiatan</a></li>
            <li><a href="#dokumentasi">Dokumentasi</a></li>
            <li>
                @auth
                    <a href="{{ auth()->user()->dashboardUrl() ?? route('home') }}" class="btn-login">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-login">Login Pengurus</a>
                @endauth
            </li>
        </ul>
    </div>
</header>

<script>
(function () {
    const btn = document.getElementById('navToggle');
    const menu = document.getElementById('navLinks');
    if (!btn || !menu) return;

    const setOpen = open => {
        menu.classList.toggle('open', open);
        btn.classList.toggle('open', open);
        btn.setAttribute('aria-expanded', open);
    };

    btn.addEventListener('click', () => setOpen(!menu.classList.contains('open')));
    menu.addEventListener('click', e => { if (e.target.closest('a')) setOpen(false); });
    document.addEventListener('click', e => {
        if (!e.target.closest('.navbar')) setOpen(false);
    });
})();
</script>