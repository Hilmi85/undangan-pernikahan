<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#edf4fb">
    <title>Masuk Admin · Undangan</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css').'?v='.filemtime(public_path('css/admin.css')) }}">
</head>
<body class="login-page">
    <main class="login-card">
        <a class="login-brand" href="{{ route('home') }}" aria-label="Undangan, halaman tema">
            <span class="admin-brand-mark" aria-hidden="true">U</span>
            <span class="admin-brand-copy"><strong>Undangan</strong><small>Ruang pengelola</small></span>
        </a>
        <p class="admin-eyebrow">Akses administrator</p>
        <h1>Masuk admin</h1>
        <p class="muted">Masuk untuk mengelola undangan, tema, dan publikasi.</p>

        @if ($errors->any())
            <div class="notice notice-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login.store') }}" method="post" class="form-stack">
            @csrf
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email')<span class="field-error">{{ $message }}</span>@enderror

            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password')<span class="field-error">{{ $message }}</span>@enderror

            <label class="checkbox-row" for="remember">
                <input id="remember" name="remember" type="checkbox" value="1">
                <span>Ingat saya di perangkat ini</span>
            </label>

            <button class="button button-primary button-full" type="submit">
                <span>Masuk ke dashboard</span>
                <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
            </button>
        </form>
    </main>
</body>
</html>
