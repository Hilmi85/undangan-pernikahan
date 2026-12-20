<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin · Undangan</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-page">
    <main class="login-card">
        <p class="admin-eyebrow">Panel pengelola</p>
        <h1>Masuk admin</h1>
        <p class="muted">Gunakan akun administrator untuk mengelola undangan.</p>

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

            <button class="button button-primary button-full" type="submit">Masuk</button>
        </form>
    </main>
</body>
</html>
