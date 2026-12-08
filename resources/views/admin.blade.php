<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>@yield('title', 'Dashboard Admin') - Styles Squad</title>

    <style>
        :root {
            --admin-lavender: #5b4b8a;
            --admin-sidebar: #4c3b74;
            --admin-sidebar-hover: #6d5aa6;
            --admin-accent: #0369a1;
            --admin-background: #f8faff;
            --admin-text: #2f2c38;
            --admin-muted: #6b6576;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--admin-background);
            color: var(--admin-text);
            font-family: Arial, sans-serif;
        }

        .topbar {
            position: sticky;
            z-index: 3;
            top: 0;
            display: flex;
            min-height: 64px;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 10px 24px;
            background: var(--admin-lavender);
            color: #fff;
        }

        .brand {
            display: grid;
            gap: 3px;
            color: #fff;
            font-weight: 800;
            text-decoration: none;
        }

        .brand small {
            color: #c4b5fd;
            font-size: 12px;
            font-weight: 400;
        }

        .account {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .account-info {
            display: grid;
            gap: 3px;
            text-align: right;
        }

        .account-name {
            font-size: 14px;
            font-weight: 700;
        }

        .account-email {
            color: #c4b5fd;
            font-size: 12px;
        }

        .logout {
            padding: 9px 14px;
            border: 1px solid #38bdf8;
            border-radius: 7px;
            background: transparent;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
        }

        .logout:hover,
        .logout:focus-visible {
            background: #5b4b8a;
        }

        .app-shell {
            min-height: calc(100vh - 64px);
        }

        .sidebar {
            position: fixed;
            top: 64px;
            bottom: 0;
            left: 0;
            width: 235px;
            padding: 24px 12px;
            background: var(--admin-sidebar);
            color: #ede7f6;
        }

        .sidebar-title {
            margin: 0 10px 13px;
            color: #bae6fd;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .1em;
        }

        .sidebar nav {
            display: grid;
            gap: 6px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 11px;
            border-radius: 8px;
            color: #ede7f6;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .sidebar a:hover,
        .sidebar a:focus-visible,
        .sidebar a.active {
            background: var(--admin-sidebar-hover);
            color: #fff;
        }

        .nav-icon {
            width: 18px;
            text-align: center;
        }

        .workspace {
            min-height: calc(100vh - 64px);
            margin-left: 235px;
            padding: 32px clamp(18px, 4vw, 46px) 28px;
        }

        .content {
            width: min(1120px, 100%);
            margin: 0 auto;
        }

        .welcome {
            margin-bottom: 24px;
        }

        h1 {
            margin: 0 0 7px;
            font-size: clamp(24px, 3vw, 31px);
        }

        .subtitle {
            margin: 0;
            color: var(--admin-muted);
            line-height: 1.5;
        }

        footer {
            margin-top: 30px;
            padding: 16px;
            color: var(--admin-muted);
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 900px) {
            .sidebar {
                position: static;
                width: auto;
                padding: 12px;
            }

            .sidebar-title {
                margin-bottom: 8px;
            }

            .sidebar nav {
                display: flex;
                overflow-x: auto;
                gap: 6px;
            }

            .sidebar a {
                flex: 0 0 auto;
                padding: 10px;
            }

            .workspace {
                margin-left: 0;
                padding-top: 24px;
            }
        }

        @media (max-width: 640px) {
            .topbar {
                align-items: flex-start;
                padding: 12px 15px;
            }

            .account {
                align-items: flex-end;
                flex-direction: column;
                gap: 7px;
            }

            .account-name {
                font-size: 12px;
            }

            .account-email {
                font-size: 11px;
            }

        }
    </style>
</head>

<body>
<header class="topbar">
    <a class="brand" href="{{ route('admin.dashboard') }}">
        {{ $settings->store_name }}
        <small>{{ $settings->address }}</small>
    </a>
    <div class="account">
        <div class="account-info">
            <span class="account-name">{{ auth()->user()->name }}</span>
            <span class="account-email">{{ auth()->user()->email }}</span>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="logout" type="submit">Keluar</button>
        </form>
    </div>
</header>

<div class="app-shell">
    <aside class="sidebar">
        <p class="sidebar-title">MENU ADMIN</p>
        <nav aria-label="Menu admin">
            <a class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}" @if(request()->routeIs('admin.products.*')) aria-current="page" @endif><span class="nav-icon" aria-hidden="true">â–£</span>Kelola Produk</a>
            <a class="{{ request()->routeIs('admin.promos.*') ? 'active' : '' }}" href="{{ route('admin.promos.index') }}" @if(request()->routeIs('admin.promos.*')) aria-current="page" @endif><span class="nav-icon" aria-hidden="true">%</span>Kelola Promo</a>
            <a class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}" @if(request()->routeIs('admin.orders.*')) aria-current="page" @endif><span class="nav-icon" aria-hidden="true">â–¤</span>Riwayat Pembeli</a>
            <a href="{{ route('home') }}"><span class="nav-icon" aria-hidden="true">â—‰</span>Website Toko</a>
            <a class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}" @if(request()->routeIs('admin.settings.*')) aria-current="page" @endif><span class="nav-icon" aria-hidden="true">âš™</span>Pengaturan Website</a>
        </nav>
    </aside>

    <main class="workspace">
        <div class="content">
            <section class="welcome">
                <h1>Dashboard Admin</h1>
                <p class="subtitle">Selamat datang, {{ auth()->user()->name }}. Pilih menu di sisi kiri untuk membuka halaman yang ingin dikelola.</p>
            </section>

            @yield('admin-content')

            <footer>{{ $settings->store_name }} â€” {{ $settings->tagline }}</footer>
        </div>
    </main>
</div>
</body>
</html>
