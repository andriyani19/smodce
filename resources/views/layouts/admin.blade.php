<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') – SMODCE</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    @include('partials.motion-head', ['dashboard' => true])
</head>
<body>
<div class="app">
    @include('admin.partials.sidebar')

    <main class="main">
        <button class="menu-btn" id="menuBtn" type="button" aria-label="Menu">
            <iconify-icon icon="mdi:menu"></iconify-icon>
        </button>
        <p class="crumb">Admin</p>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</div>

<script>
(function () {
    const btn = document.getElementById('menuBtn');
    const mobile = () => matchMedia('(max-width: 860px)').matches;
    if (btn) btn.addEventListener('click', () => {
        if (mobile()) document.body.classList.toggle('sidebar-open');
        else document.body.classList.toggle('sidebar-collapsed');
    });
    document.addEventListener('click', e => {
        if (!document.body.classList.contains('sidebar-open')) return;
        if (e.target.closest('#sidebar') || e.target.closest('#menuBtn')) return;
        document.body.classList.remove('sidebar-open');
    });
})();
</script>
<script src="{{ asset('js/admin/admin.js') }}"></script>
@stack('scripts')
@include('partials.motion-scripts', ['dashboard' => true])
</body>
</html>