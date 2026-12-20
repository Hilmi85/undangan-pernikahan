<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="@yield('html-class')">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="@yield('theme-color', '#f7f4ed')">
    @hasSection('description')<meta name="description" content="@yield('description')">@endif
    @hasSection('robots')<meta name="robots" content="@yield('robots')">@endif
    @hasSection('canonical')
        <link rel="canonical" href="@yield('canonical')">
        <meta property="og:url" content="@yield('canonical')">
    @endif
    @hasSection('social-title')
        <meta property="og:type" content="website">
        <meta property="og:locale" content="id_ID">
        <meta property="og:site_name" content="{{ config('app.name', 'Undangan Pernikahan') }}">
        <meta property="og:title" content="@yield('social-title')">
        <meta name="twitter:card" content="summary">
        <meta name="twitter:title" content="@yield('social-title')">
    @endif
    @hasSection('social-description')
        <meta property="og:description" content="@yield('social-description')">
        <meta name="twitter:description" content="@yield('social-description')">
    @endif
    <title>@yield('title', config('app.name', 'Undangan Pernikahan'))</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @hasSection('theme-stylesheet')<link rel="stylesheet" href="@yield('theme-stylesheet')">@endif
</head>
<body class="@yield('body-class')">
    <a class="skip-link" href="#main-content">Lewati ke konten</a>

    <header class="site-header">
        <a class="brand" href="{{ route('home') }}" aria-label="Undangan, kembali ke halaman utama">U<span>.</span></a>
        <nav class="site-nav" aria-label="Navigasi utama">
            @hasSection('navigation')
                @yield('navigation')
            @else
                <a href="#cerita">Cerita</a>
                <a href="#acara">Acara</a>
            @endif
        </nav>
    </header>

    <main id="main-content">
        @yield('content')
    </main>

    <footer class="site-footer">
        <p>Dibuat dengan penuh rasa syukur.</p>
        <small>&copy; {{ now()->year }} {{ config('app.name', 'Undangan Pernikahan') }}</small>
    </footer>

    @stack('scripts')
</body>
</html>
