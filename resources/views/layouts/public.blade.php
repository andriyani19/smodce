<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') – SMODCE</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/public/style.css') }}">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    @include('partials.motion-head')
</head>
<body>
    @include('public.partials.navbar')
    @yield('content')
    @include('public.partials.footer')

    @include('partials.motion-scripts')
    @stack('scripts')
</body>
</html>