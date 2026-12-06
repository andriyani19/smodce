<aside class="sidebar" id="sidebar">
    <div class="side-top">
        <div class="brand">
            <div class="logo">
                <img src="{{ asset('images/Logo_Smodce.png') }}" alt="" onerror="this.remove()">
                <iconify-icon class="logo-fb" icon="mdi:music-circle"></iconify-icon>
            </div>
            <span class="txt">SMODCE</span>
        </div>

        <p class="menu-label txt">PENGURUS</p>
        <nav class="menu">
            <a href="{{ route('sekretaris.dashboard') }}"
               class="{{ request()->routeIs('sekretaris.dashboard') ? 'active' : '' }}" title="Dashboard">
                <iconify-icon icon="mdi:view-dashboard-outline"></iconify-icon>
                <span class="txt">Dashboard</span>
            </a>
            <a href="{{ route('sekretaris.anggota.index') }}"
               class="{{ request()->routeIs('sekretaris.anggota.*') ? 'active' : '' }}" title="Data Anggota">
                <iconify-icon icon="mdi:account-group-outline"></iconify-icon>
                <span class="txt">Data Anggota</span>
            </a>
            <a href="{{ route('sekretaris.kegiatan.index') }}"
               class="{{ request()->routeIs('sekretaris.kegiatan.*') ? 'active' : '' }}" title="Manajemen Kegiatan">
                <iconify-icon icon="mdi:calendar-star"></iconify-icon>
                <span class="txt">Manajemen Kegiatan</span>
            </a>
            <a href="{{ route('sekretaris.absensi.index') }}"
               class="{{ request()->routeIs('sekretaris.absensi.*') ? 'active' : '' }}" title="Absensi">
                <iconify-icon icon="mdi:clipboard-check-outline"></iconify-icon>
                <span class="txt">Absensi</span>
            </a>
            <a href="{{ route('sekretaris.dokumentasi.index') }}"
               class="{{ request()->routeIs('sekretaris.dokumentasi.*') ? 'active' : '' }}" title="Dokumentasi Kegiatan">
                <iconify-icon icon="mdi:image-multiple-outline"></iconify-icon>
                <span class="txt">Dokumentasi Kegiatan</span>
            </a>
        </nav>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout" title="Keluar">
            <iconify-icon icon="mdi:logout"></iconify-icon>
            <span class="txt">Keluar</span>
        </button>
    </form>
</aside>