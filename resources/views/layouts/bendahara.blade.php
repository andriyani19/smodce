<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') – SMODCE</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sekretaris/sekretaris.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bendahara/bendahara.css') }}">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    @include('partials.motion-head', ['dashboard' => true])
</head>
<body>
<div class="app">
    @include('bendahara.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <button class="menu-btn" id="menuBtn" type="button" aria-label="Buka/tutup sidebar">
                <iconify-icon icon="mdi:menu"></iconify-icon>
            </button>
        
            {{-- BARU --}}
            <a href="{{ route('password.ganti') }}" class="menu-btn" title="Ganti Password" aria-label="Ganti Password"
            style="margin-left:auto;text-decoration:none">
                <iconify-icon icon="mdi:lock-reset"></iconify-icon>
            </a>
        </div>
        <p class="crumb">Bendahara</p>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</div>

<script src="{{ asset('js/bendahara/bendahara.js') }}"></script>
<script>
(function () {
    const btn = document.getElementById('menuBtn');
    const mobile = () => matchMedia('(max-width: 860px)').matches;
    if (btn) btn.addEventListener('click', () => {
        if (mobile()) document.body.classList.toggle('sidebar-open');
    });
    document.addEventListener('click', e => {
        if (!document.body.classList.contains('sidebar-open')) return;
        if (e.target.closest('#sidebar') || e.target.closest('#menuBtn')) return;
        document.body.classList.remove('sidebar-open');
    });
})();
</script>
@stack('scripts')
@include('partials.motion-scripts', ['dashboard' => true])
</body>
</html>