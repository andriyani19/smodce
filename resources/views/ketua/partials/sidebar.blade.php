{{-- Simpan sebagai file sidebar ketua milikmu (mis. resources/views/ketua/partials/sidebar.blade.php) --}}
<aside class="sidebar" id="sidebar">
    <div>
        <div class="brand">
            <div class="logo">
                <img src="{{ asset('images/Logo_Smodce.png') }}" alt="" onerror="this.remove()">
                <iconify-icon class="logo-fb" icon="mdi:music-note"></iconify-icon>
            </div>
            <span class="txt">SMODCE</span>
        </div>

        <p class="menu-label txt">PENGURUS</p>
        <nav class="menu">
            <a href="{{ route('ketua.dashboard') }}" class="{{ request()->routeIs('ketua.dashboard') ? 'active' : '' }}" title="Dashboard">
                <iconify-icon icon="mdi:view-dashboard-outline"></iconify-icon><span class="txt">Dashboard</span>
            </a>
            <a href="{{ route('ketua.anggota.index') }}" class="{{ request()->routeIs('ketua.anggota.*') ? 'active' : '' }}" title="Data Anggota">
                <iconify-icon icon="mdi:account-group-outline"></iconify-icon><span class="txt">Data Anggota</span>
            </a>
            <a href="{{ route('ketua.pengurus.index') }}" class="{{ request()->routeIs('ketua.pengurus.*') ? 'active' : '' }}" title="Manajemen Pengurus">
                <iconify-icon icon="mdi:account-tie-outline"></iconify-icon><span class="txt">Manajemen Pengurus</span>
            </a>
            <a href="{{ route('ketua.kegiatan.index') }}" class="{{ request()->routeIs('ketua.kegiatan.*') ? 'active' : '' }}" title="Manajemen Kegiatan">
                <iconify-icon icon="mdi:calendar-star"></iconify-icon><span class="txt">Manajemen Kegiatan</span>
            </a>
            <a href="{{ route('ketua.absensi.index') }}" class="{{ request()->routeIs('ketua.absensi.*') ? 'active' : '' }}" title="Absensi">
                <iconify-icon icon="mdi:clipboard-check-outline"></iconify-icon><span class="txt">Absensi</span>
            </a>
            <a href="{{ route('ketua.keuangan.index') }}" class="{{ request()->routeIs('ketua.keuangan.*') ? 'active' : '' }}" title="Keuangan">
                <iconify-icon icon="mdi:cash-multiple"></iconify-icon><span class="txt">Keuangan</span>
            </a>
            <a href="{{ route('ketua.laporan.index') }}" class="{{ request()->routeIs('ketua.laporan.*') ? 'active' : '' }}" title="Laporan">
                <iconify-icon icon="mdi:file-chart-outline"></iconify-icon><span class="txt">Laporan</span>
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