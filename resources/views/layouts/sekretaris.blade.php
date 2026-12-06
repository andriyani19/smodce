<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') – SMODCE</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sekretaris/sekretaris.css') }}">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    @include('partials.motion-head', ['dashboard' => true])
</head>
<body>
<div class="app">
    @include('sekretaris.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <button class="menu-btn" id="menuBtn" type="button" aria-label="Buka/tutup sidebar">
                <iconify-icon icon="mdi:menu"></iconify-icon>
            </button>
            <div class="date-pill">
                <iconify-icon icon="mdi:calendar-blank-outline"></iconify-icon>
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>

            {{-- BARU --}}
            <a href="{{ route('password.ganti') }}" class="menu-btn" title="Ganti Password" aria-label="Ganti Password"
            style="margin-left:auto;text-decoration:none">
                <iconify-icon icon="mdi:lock-reset"></iconify-icon>
            </a>
        </div>
        <p class="crumb">Sekretaris</p>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jsbarcode/3.11.6/JsBarcode.all.min.js"></script>
<script>
    window.renderBarcode = function (svg, code) {
        JsBarcode(svg, code, {
            format: 'CODE128', displayValue: false,
            width: 2, height: 40, margin: 0, lineColor: '#2b3a67'
        });
        const w = svg.getAttribute('width'), h = svg.getAttribute('height');
        svg.setAttribute('viewBox', `0 0 ${parseInt(w)} ${parseInt(h)}`);
        svg.setAttribute('preserveAspectRatio', 'none');
        svg.removeAttribute('width');
        svg.removeAttribute('height');
    };
</script>
<script src="{{ asset('js/sekretaris/sekretaris.js') }}"></script>
@stack('scripts')
@include('partials.motion-scripts', ['dashboard' => true])
</body>
</html>