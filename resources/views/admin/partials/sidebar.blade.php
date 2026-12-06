<aside class="sidebar" id="sidebar">
    <div class="side-top">
        <div class="brand">
            <img src="{{ asset('images/Logo_Smodce.png') }}" alt="" onerror="this.style.display='none'">
            <span class="txt">SMODCE</span>
        </div>

        <p class="menu-label txt">MENU</p>
        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Dashboard">
                <iconify-icon icon="mdi:view-dashboard-outline"></iconify-icon>
                <span class="txt">Dashboard</span>
            </a>
            <a href="{{ route('admin.pengurus.index') }}" class="{{ request()->routeIs('admin.pengurus.*') ? 'active' : '' }}" title="Data Pengurus">
                <iconify-icon icon="mdi:account-group-outline"></iconify-icon>
                <span class="txt">Data Pengurus</span>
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