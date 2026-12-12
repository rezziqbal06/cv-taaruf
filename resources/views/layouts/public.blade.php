<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', "CV Ta'aruf Syar'i")</title>
    <meta name="description" content="Biodata Ta'aruf Syar'i bermanahaj sunnah dengan akses wali dan perantara resmi.">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/png" href="{{ asset('favicon.png') }}">
    {{ Vite::fonts() }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[var(--cv-bg)] text-[var(--cv-text)] font-sans antialiased selection:bg-[var(--cv-accent)] selection:text-[#FDFBF7]">
    @yield('content')
</body>
</html>
