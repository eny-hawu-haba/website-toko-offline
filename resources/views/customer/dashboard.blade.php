<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Dashboard Pelanggan | Styles Squad</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; flex-direction: column; background: #f8faff; color: #4c3b74; font-family: Arial, sans-serif; }
        header { padding: 20px 6%; display: flex; justify-content: space-between; align-items: center; background: #4c3b74; color: white; }
        header strong { color: #c4b5fd; font-size: 20px; }
        header a { color: white; text-decoration: none; }
        main { width: 90%; max-width: 1000px; margin: 38px auto; flex: 1; }
        .welcome { margin-bottom: 24px; }
        .welcome h1 { margin-bottom: 8px; }
        .welcome p { color: #666; }
        .actions { display: flex; flex-wrap: wrap; gap: 12px; }
        .actions a { display: inline-block; padding: 12px 18px; border-radius: 8px; background: #0369a1; color: white; text-decoration: none; font-weight: 700; }
        .actions a.secondary { background: #4c3b74; }
        footer { padding: 18px; background: #4c3b74; color: white; text-align: center; }
        @media(max-width: 520px) { header { padding: 18px 5%; } header strong { font-size: 17px; } main { width: 92%; margin: 28px auto; } }
    </style>
</head>
<body>
<header>
    <strong>STYLES SQUAD</strong>
    <a href="{{ route('home') }}">Kembali ke beranda</a>
</header>
<main>
    <section class="welcome">
        <h1>Dashboard Pelanggan</h1>
        <p>Selamat datang kembali, {{ auth()->user()->name }}.</p>
        @if(session('success'))
            <p role="status">{{ session('success') }}</p>
        @endif
        <div class="actions">
            <a href="{{ route('produk') }}">Lihat Produk</a>
            <a href="{{ route('keranjang') }}" class="secondary">Keranjang Belanja</a>
        </div>
    </section>

    @include('partials.account-profile')
</main>
<footer>Â© 2026 Styles Squad Â· Gaya Kamu, Cerita Kamu.</footer>
</body>
</html>
