<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Daftar Akun | Styles Squad</title>
    <style>
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 24px; background: linear-gradient(135deg, #4c3b74, #075985); font-family: Arial, sans-serif; color: #4c3b74; }
        .card { width: min(100%, 430px); padding: 38px; border-radius: 18px; background: #fff; box-shadow: 0 18px 50px #0004; }
        h1 { margin: 0 0 8px; color: #0369a1; }
        p { color: #666; }
        label { display: block; margin: 18px 0 7px; font-weight: 700; }
        input { width: 100%; padding: 13px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px; }
        .password-field { position: relative; line-height: 0; }
        .password-field input { height: 48px; padding-right: 48px; line-height: normal; }
        .password-toggle {
            position: absolute;
            top: 50%;
            right: 10px;
            width: 34px;
            height: 34px;
            margin: 0;
            padding: 7px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: #0369a1;
            transform: translateY(-50%);
            cursor: pointer;
            line-height: 0;
        }
        .password-toggle svg { display: block; width: 20px; height: 20px; }
        .password-toggle:focus-visible { outline: 2px solid #0369a1; outline-offset: 2px; }
        button { width: 100%; margin-top: 22px; padding: 14px; border: 0; border-radius: 8px; background: #0369a1; color: white; font-weight: 700; cursor: pointer; }
        .errors { margin-top: 14px; color: #075985; }
        .links { margin-top: 22px; text-align: center; line-height: 2; }
        a { color: #0369a1; }
    </style>
</head>
<body>
<main class="card">
    <h1>Buat Akun</h1>
    <p>Daftar sebagai pelanggan untuk berbelanja di Styles Squad.</p>
    @if ($errors->any())
        <ul class="errors" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form action="{{ route('register.process') }}" method="POST">
        @csrf
        <label for="name">Nama lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        <label for="password">Password</label>
        <div class="password-field">
            <input id="password" type="password" name="password" autocomplete="new-password" required>
            <button class="password-toggle" type="button" data-password-toggle="password" aria-label="Tampilkan password" aria-pressed="false">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            </button>
        </div>
        <label for="password_confirmation">Konfirmasi password</label>
        <div class="password-field">
            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
            <button class="password-toggle" type="button" data-password-toggle="password_confirmation" aria-label="Tampilkan konfirmasi password" aria-pressed="false">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            </button>
        </div>
        <button type="submit">Daftar</button>
    </form>
    <div class="links">
        <a href="{{ route('login') }}">Sudah punya akun? Masuk</a><br>
        <a href="{{ route('home') }}">Kembali ke beranda</a>
    </div>
</main>
<script>
    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.dataset.passwordToggle);
            const showPassword = input.type === 'password';

            input.type = showPassword ? 'text' : 'password';
            button.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
            button.setAttribute('aria-label', showPassword
                ? 'Sembunyikan ' + (input.id === 'password' ? 'password' : 'konfirmasi password')
                : 'Tampilkan ' + (input.id === 'password' ? 'password' : 'konfirmasi password'));
        });
    });
</script>
</body>
</html>
