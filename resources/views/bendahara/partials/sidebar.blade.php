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
            <a href="{{ route('bendahara.dashboard') }}"
               class="{{ request()->routeIs('bendahara.dashboard') ? 'active' : '' }}" title="Dashboard">
                <iconify-icon icon="mdi:view-dashboard-outline"></iconify-icon>
                <span class="txt">Dashboard</span>
            </a>
            <a href="{{ route('bendahara.pemasukan.index') }}"
               class="{{ request()->routeIs('bendahara.pemasukan.*') ? 'active' : '' }}" title="Data Pemasukan">
                <iconify-icon icon="mdi:cash-plus"></iconify-icon>
                <span class="txt">Data Pemasukan</span>
            </a>
            <a href="{{ route('bendahara.pengeluaran.index') }}"
                class="{{ request()->routeIs('bendahara.pengeluaran.*') ? 'active' : '' }}" title="Data Pengeluaran">
                <iconify-icon icon="mdi:cash-minus"></iconify-icon>
                <span class="txt">Data Pengeluaran</span>
            </a>
            <a href="{{ route('bendahara.kas.index') }}"
                class="{{ request()->routeIs('bendahara.kas.*') ? 'active' : '' }}" title="Kas Anggota">
                <iconify-icon icon="mdi:account-cash-outline"></iconify-icon>
                <span class="txt">Kas Anggota</span>
            </a>
            <a href="{{ route('bendahara.laporan.index') }}"
                class="{{ request()->routeIs('bendahara.laporan.*') ? 'active' : '' }}" title="Laporan Keuangan">
                <iconify-icon icon="mdi:file-chart-outline"></iconify-icon>
                <span class="txt">Laporan Keuangan</span>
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