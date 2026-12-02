<style>
    .kasir-topbar {
        position: fixed;
        z-index: 40;
        top: 0;
        right: 0;
        left: 0;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 0 24px;
        background: #075985;
        color: #fff;
        box-shadow: 0 2px 12px rgba(15, 23, 42, .12);
    }

    .kasir-topbar-brand {
        display: flex;
        align-items: center;
        gap: 11px;
        flex: 0 0 auto;
        color: #fff;
        text-decoration: none;
        font-weight: 800;
        letter-spacing: .03em;
        white-space: nowrap;
    }

    .kasir-topbar-brand span {
        display: grid;
        width: 38px;
        height: 38px;
        place-items: center;
        border-radius: 9px;
        background: #0369a1;
        color: #fff;
    }

    .kasir-topbar-account {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        min-width: 0;
        font-size: 13px;
    }

    .kasir-topbar-user {
        min-width: 0;
        text-align: right;
    }

    .kasir-topbar-account strong {
        max-width: 220px;
        overflow: hidden;
        display: block;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .kasir-topbar-account small {
        display: block;
        margin-top: 2px;
        color: #bae6fd;
        white-space: nowrap;
    }

    .kasir-topbar-account form {
        flex: 0 0 auto;
        margin: 0;
    }

    .kasir-topbar-logout {
        display: block;
        padding: 8px 12px;
        border: 1px solid #7dd3fc;
        border-radius: 7px;
        background: transparent;
        color: #fff;
        cursor: pointer;
        font-weight: 700;
        white-space: nowrap;
    }

    @media (max-width: 560px) {
        .kasir-topbar {
            gap: 10px;
            padding: 0 12px;
        }

        .kasir-topbar-brand {
            gap: 7px;
            font-size: 12px;
        }

        .kasir-topbar-brand span {
            width: 32px;
            height: 32px;
        }

        .kasir-topbar-account {
            gap: 8px;
            font-size: 11px;
        }

        .kasir-topbar-account strong {
            max-width: 110px;
        }

        .kasir-topbar-logout {
            padding: 7px 9px;
        }
    }

    @media (max-width: 380px) {
        .kasir-topbar-account small {
            display: none;
        }

        .kasir-topbar-account strong {
            max-width: 90px;
        }
    }

    .kasir-sidebar {
        position: fixed;
        z-index: 20;
        top: 64px;
        bottom: 0;
        left: 0;
        width: 224px;
        padding: 16px 10px;
        overflow-y: auto;
        background: #06152f;
        color: #cbd5e1;
    }

    .kasir-sidebar-profile {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 6px 14px;
        padding-bottom: 14px;
        border-bottom: 1px solid #1e2d4d;
    }

    .kasir-sidebar-avatar {
        display: grid;
        width: 36px;
        height: 36px;
        flex: 0 0 auto;
        place-items: center;
        border-radius: 8px;
        background: #f1e7dd;
        color: #7a3f24;
        font-size: 18px;
    }

    .kasir-sidebar-profile-copy strong,
    .kasir-sidebar-profile-copy span {
        display: block;
    }

    .kasir-sidebar-profile-copy strong {
        color: #f8fafc;
        font-size: 12px;
    }

    .kasir-sidebar-profile-copy span {
        margin-top: 4px;
        color: #38bdf8;
        font-size: 9px;
        line-height: 1.35;
    }

    .kasir-sidebar-title {
        margin: 0 8px 7px;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .kasir-sidebar nav {
        display: grid;
        gap: 4px;
    }

    .kasir-sidebar nav + .kasir-sidebar-title {
        margin-top: 18px;
    }

    .kasir-sidebar-link {
        display: grid;
        grid-template-columns: 21px minmax(0, 1fr);
        align-items: center;
        column-gap: 10px;
        min-height: 48px;
        padding: 7px 8px;
        border-radius: 8px;
        color: #cbd5e1;
        text-decoration: none;
    }

    .kasir-sidebar-link:hover,
    .kasir-sidebar-link.active {
        background: #13284a;
        color: #fff;
    }

    .kasir-sidebar-link.active {
        box-shadow: inset 3px 0 #38bdf8;
    }

    .kasir-sidebar-icon {
        width: 18px;
        height: 18px;
        color: #94a3b8;
    }

    .kasir-sidebar-link.active .kasir-sidebar-icon {
        color: #38bdf8;
    }

    .kasir-sidebar-copy strong,
    .kasir-sidebar-copy small {
        display: block;
    }

    .kasir-sidebar-copy strong {
        font-size: 12px;
    }

    .kasir-sidebar-copy small {
        margin-top: 4px;
        color: #94a3b8;
        font-size: 9px;
        line-height: 1.35;
    }

    body.kasir-app-with-sidebar {
        padding-top: 64px;
    }

    body.kasir-app-with-sidebar main.kasir-page-main {
        width: calc(100% - 224px);
        max-width: 1120px;
        margin: 28px 24px 48px 248px;
    }

    @media (max-width: 900px) {
        .kasir-sidebar {
            position: static;
            width: auto;
            padding: 12px;
        }

        .kasir-sidebar-profile {
            margin-bottom: 12px;
        }

        .kasir-sidebar nav {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 6px;
        }

        body.kasir-app-with-sidebar main.kasir-page-main {
            width: auto;
            margin: 24px auto;
        }
    }

    @media (max-width: 560px) {
        .kasir-sidebar nav {
            grid-template-columns: 1fr;
        }
    }
</style>

<header class="kasir-topbar">
    <a class="kasir-topbar-brand" href="{{ route('kasir.dashboard') }}">
        <span aria-hidden="true">S</span>
        STYLES SQUAD
    </a>
    <div class="kasir-topbar-account">
        <div class="kasir-topbar-user">
            <strong>{{ auth()->user()->name }}</strong>
            <small>Akun kasir</small>
        </div>
        <form method="POST" action="{{ route('kasir.logout') }}">
            @csrf
            <button class="kasir-topbar-logout" type="submit">Keluar</button>
        </form>
    </div>
</header>

<aside class="kasir-sidebar" aria-label="Navigasi kasir">
    <div class="kasir-sidebar-profile">
        <span class="kasir-sidebar-avatar" aria-hidden="true">♟</span>
        <span class="kasir-sidebar-profile-copy">
            <strong>Kasir / Point of Sale (POS)</strong>
            <span>Halaman utama untuk melayani transaksi pembelian langsung</span>
        </span>
    </div>

    <p class="kasir-sidebar-title">1. Halaman utama kasir</p>
    <nav>
        <a class="kasir-sidebar-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}" href="{{ route('kasir.dashboard') }}">
            <svg class="kasir-sidebar-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect></svg>
            <span class="kasir-sidebar-copy"><strong>Dashboard Kasir</strong><small>Ringkasan transaksi hari ini</small></span>
        </a>
        <a class="kasir-sidebar-link {{ request()->routeIs('kasir.sales.create') ? 'active' : '' }}" href="{{ route('kasir.sales.create') }}">
            <svg class="kasir-sidebar-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="20" r="1"></circle><circle cx="19" cy="20" r="1"></circle><path d="M3 4h2l2.4 11h11l2-7H6"></path></svg>
            <span class="kasir-sidebar-copy"><strong>Transaksi Baru</strong><small>Melayani pembelian langsung</small></span>
        </a>
        <a class="kasir-sidebar-link {{ request()->routeIs('kasir.sales.index', 'kasir.sales.receipt') ? 'active' : '' }}" href="{{ route('kasir.sales.index') }}">
            <svg class="kasir-sidebar-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="3" width="16" height="18" rx="1"></rect><path d="M8 7h8M8 11h8M8 15h5"></path></svg>
            <span class="kasir-sidebar-copy"><strong>Riwayat Transaksi</strong><small>Melihat transaksi sebelumnya</small></span>
        </a>
        <a class="kasir-sidebar-link {{ request()->routeIs('kasir.orders.*') ? 'active' : '' }}" href="{{ route('kasir.orders.index') }}">
            <svg class="kasir-sidebar-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16v13H4z"></path><path d="m8 7 4-4 4 4M8 11h8M8 15h5"></path></svg>
            <span class="kasir-sidebar-copy"><strong>Pesanan Masuk</strong><small>Melihat pesanan pelanggan</small></span>
        </a>
    </nav>

    <p class="kasir-sidebar-title">2. Menu tambahan untuk kasir</p>
    <nav>
        <a class="kasir-sidebar-link {{ request()->routeIs('kasir.stock.*') ? 'active' : '' }}" href="{{ route('kasir.stock.index') }}">
            <svg class="kasir-sidebar-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16v13H4z"></path><path d="M8 7V5h8v2M9 12h6M12 9v6"></path></svg>
            <span class="kasir-sidebar-copy"><strong>Stok Produk</strong><small>Melihat ketersediaan barang</small></span>
        </a>
    </nav>
</aside>
