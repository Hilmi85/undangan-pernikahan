<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7f4">
    <title>@yield('title', 'Dashboard Admin') · Undangan</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <a class="skip-link" href="#main-content">Lewati ke konten</a>
    <div class="admin-shell">
        <aside class="admin-sidebar" aria-label="Panel pengelola">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <span class="admin-brand-mark" aria-hidden="true">U</span>
                <span class="admin-brand-copy">
                    <strong>Undangan</strong>
                    <small>Ruang pengelola</small>
                </span>
            </a>

            <p class="admin-nav-label">Menu utama</p>
            <nav class="admin-nav" aria-label="Navigasi utama">
                <a href="{{ route('admin.dashboard') }}" @class(['admin-nav-link', 'is-active' => request()->routeIs('admin.dashboard')]) @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                    <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="3.5" y="3.5" width="7" height="7" rx="1.5" />
                        <rect x="13.5" y="3.5" width="7" height="7" rx="1.5" />
                        <rect x="3.5" y="13.5" width="7" height="7" rx="1.5" />
                        <rect x="13.5" y="13.5" width="7" height="7" rx="1.5" />
                    </svg>
                    <span>Ringkasan</span>
                </a>
                <a href="{{ route('admin.invitations.index') }}" @class(['admin-nav-link', 'is-active' => request()->routeIs('admin.invitations.*')]) @if (request()->routeIs('admin.invitations.*')) aria-current="page" @endif>
                    <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="3.5" y="5" width="17" height="14" rx="2" />
                        <path d="m4.5 6.5 7.5 6 7.5-6" />
                    </svg>
                    <span>Undangan</span>
                </a>
                <a href="{{ route('admin.themes.index') }}" @class(['admin-nav-link', 'is-active' => request()->routeIs('admin.themes.*')]) @if (request()->routeIs('admin.themes.*')) aria-current="page" @endif>
                    <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M12 3.5a8.5 8.5 0 1 0 0 17h1.1a1.8 1.8 0 0 0 1.4-2.9 1.7 1.7 0 0 1 1.3-2.8h1.1A3.6 3.6 0 0 0 20.5 11 7.5 7.5 0 0 0 12 3.5Z" />
                        <circle cx="7.7" cy="10" r=".9" />
                        <circle cx="11" cy="7.3" r=".9" />
                        <circle cx="15" cy="8.1" r=".9" />
                    </svg>
                    <span>Tema</span>
                </a>
            </nav>

            <div class="admin-sidebar-footer">
                <div class="admin-account">
                    <span class="admin-account-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="admin-account-copy">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>Administrator</small>
                    </span>
                </div>
                <form class="admin-logout-form" action="{{ route('admin.logout') }}" method="post">
                    @csrf
                    <button class="button button-danger admin-logout-button" type="submit">
                        <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M10 4H5.5A1.5 1.5 0 0 0 4 5.5v13A1.5 1.5 0 0 0 5.5 20H10" />
                            <path d="M14 8l4 4-4 4M18 12H9" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <main id="main-content" class="admin-main">
            @if (session('status'))
                <div class="notice notice-success" role="status">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
