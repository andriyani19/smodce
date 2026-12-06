<header class="navbar">
    <div class="container">
        <a href="{{ route('home') }}" class="logo">SMODCE</a>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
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