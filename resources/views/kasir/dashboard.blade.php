<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Dashboard Kasir - Styles Squad</title>
    <style>
        :root {
            --cashier-sky: #0369a1;
            --cashier-sky-dark: #075985;
            --cashier-lavender-soft: #ede7f6;
            --cashier-deep-lavender: #4c3b74;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f8faff;
            color: #2f2c38;
            font-family: Arial, sans-serif;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 18px 5%;
            background: var(--cashier-deep-lavender);
            color: #fff;
        }

        .brand {
            color: #fff;
            font-weight: 800;
            letter-spacing: .04em;
            text-decoration: none;
        }

        .brand small {
            display: block;
            margin-top: 5px;
            color: #c4b5fd;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        nav a,
        .button {
            display: inline-block;
            padding: 11px 15px;
            border: 0;
            border-radius: 8px;
            background: var(--cashier-sky);
            color: #fff;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
        }

        nav a:hover,
        nav a:focus-visible,
        .button:hover,
        .button:focus-visible {
            background: var(--cashier-sky-dark);
            box-shadow: 0 5px 12px #0369a133;
            transform: translateY(-2px);
        }

        nav a.secondary {
            background: var(--cashier-sky-dark);
        }

        main {
            width: min(1120px, 92%);
            margin: 36px auto;
        }

        .welcome {
            margin-bottom: 24px;
        }

        .welcome h1 {
            margin: 0 0 8px;
            font-size: clamp(24px, 4vw, 34px);
        }

        .welcome p {
            margin: 0;
            color: #676174;
        }

        .notice {
            margin: 16px 0;
            padding: 13px 15px;
            border-radius: 8px;
            background: #ede7f6;
            color: #4c3b74;
        }

        .metrics {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin: 24px 0;
        }

        .metric,
        .panel {
            padding: 21px;
            border: 1px solid #e0f2fe;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 4px 16px #2f2c380a;
        }

        .metric {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .metric:hover {
            box-shadow: 0 9px 22px #2f2c3814;
            transform: translateY(-3px);
        }

        .metric-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .metric h2 {
            margin: 0;
            color: #676174;
            font-size: 14px;
            font-weight: 600;
        }

        .metric-icon {
            display: grid;
            width: 40px;
            height: 40px;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 12px;
            background: var(--cashier-lavender-soft);
            color: var(--cashier-sky);
        }

        .metric-icon svg {
            width: 21px;
            height: 21px;
        }

        .metric p {
            margin: 0;
            color: var(--cashier-sky);
            font-size: 27px;
            font-weight: 800;
        }

        .panel {
            margin-bottom: 22px;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 17px;
        }

        .panel-heading h2 {
            margin: 0;
            font-size: 19px;
        }

        .panel-heading svg {
            width: 21px;
            height: 21px;
            flex: 0 0 auto;
            color: var(--cashier-sky);
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
        }

        .menu-item {
            min-height: 82px;
            padding: 17px;
            border: 1px solid #e0f2fe;
            border-radius: 10px;
            background: #f8faff;
            color: var(--cashier-sky-dark);
            font-weight: 700;
            text-decoration: none;
            transition: border-color .2s ease, background .2s ease, transform .2s ease, box-shadow .2s ease;
        }

        .menu-item:hover,
        .menu-item:focus-visible {
            border-color: var(--cashier-sky);
            background: var(--cashier-lavender-soft);
            box-shadow: 0 6px 15px #0369a11a;
            transform: translateY(-3px);
        }

        .menu-item small {
            display: block;
            margin-top: 7px;
            color: #676174;
            font-weight: 400;
            line-height: 1.4;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 2px 20px;
        }

        .sales-panel {
            grid-column: 1 / -1;
        }

        .panel-description {
            margin: -7px 0 20px;
            color: #676174;
            font-size: 13px;
        }

        .sales-chart {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            align-items: end;
            gap: 12px;
        }

        .sales-day {
            display: grid;
            min-width: 0;
            gap: 8px;
            text-align: center;
        }

        .sales-value {
            overflow: hidden;
            color: #676174;
            font-size: 11px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sales-bar-track {
            display: flex;
            height: 132px;
            align-items: flex-end;
            overflow: hidden;
            border-radius: 8px;
            background: #f8faff;
        }

        .sales-bar {
            width: 100%;
            min-height: 3px;
            border-radius: 7px 7px 0 0;
            background: linear-gradient(180deg, #38bdf8, var(--cashier-sky));
            transition: height .3s ease;
        }

        .sales-date {
            color: #676174;
            font-size: 12px;
            font-weight: 700;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th,
        td {
            padding: 11px 8px;
            border-bottom: 1px solid #e0f2fe;
            text-align: left;
            white-space: nowrap;
        }

        th {
            color: #676174;
            font-size: 12px;
        }

        td strong {
            color: var(--cashier-deep-lavender);
        }

        .status {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 999px;
            background: var(--cashier-lavender-soft);
            color: var(--cashier-sky-dark);
            font-size: 11px;
            font-weight: 700;
        }

        .status.unpaid {
            background: #ede7f6;
            color: #075985;
        }

        .status.awaiting {
            background: #ede7f6;
            color: #075985;
        }

        .status.paid {
            background: #ede7f6;
            color: #4c3b74;
        }

        .empty-state {
            padding: 16px 0;
            color: #676174;
            font-size: 14px;
        }

        .panel-action {
            margin-top: 16px;
        }

        .order-alerts {
            display: grid;
            gap: 12px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .order-alert {
            padding: 13px;
            border: 1px solid #e0f2fe;
            border-left: 4px solid var(--cashier-sky);
            border-radius: 8px;
            background: #f8faff;
        }

        .order-alert.needs-attention {
            border-color: #e0f2fe;
            border-left-color: #0369a1;
            background: #f0f7ff;
        }

        .order-alert-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 6px;
        }

        .order-alert strong {
            color: var(--cashier-deep-lavender);
            font-size: 13px;
        }

        .order-alert p {
            margin: 0;
            color: #676174;
            font-size: 12px;
            line-height: 1.5;
        }

        .alert-count {
            display: inline-grid;
            min-width: 25px;
            height: 25px;
            padding: 0 6px;
            place-items: center;
            border-radius: 999px;
            background: #ede7f6;
            color: #075985;
            font-size: 12px;
            font-weight: 800;
        }

        .profile {
            margin-top: 2px;
        }

        .profile .account-profile {
            margin-top: 0;
        }

        .profile .account-profile button {
            background: var(--cashier-sky);
        }

        .profile .account-profile button:hover,
        .profile .account-profile button:focus-visible {
            background: var(--cashier-sky-dark);
        }

        .profile .account-profile h2::before {
            display: inline-grid;
            width: 34px;
            height: 34px;
            margin-right: 10px;
            place-items: center;
            border-radius: 50%;
            background: var(--cashier-lavender-soft);
            color: var(--cashier-sky);
            content: "â™™";
            font-size: 20px;
            vertical-align: middle;
        }

        @media (max-width: 900px) {
            .metrics {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .menu-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            header {
                align-items: flex-start;
                flex-direction: column;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .sales-panel {
                grid-column: auto;
            }
        }

        @media (max-width: 480px) {
            main {
                margin: 24px auto;
            }

            .metrics,
            .menu-grid {
                grid-template-columns: 1fr;
            }

            .metric,
            .panel {
                padding: 17px;
            }

            .sales-chart {
                gap: 6px;
            }

            .sales-value {
                font-size: 9px;
            }

            .sales-bar-track {
                height: 100px;
            }
        }
    </style>
</head>
<body class="kasir-app-with-sidebar">
@include('partials.kasir-sidebar')
<main class="kasir-page-main">
    <section class="welcome">
        <h1>Selamat datang, {{ auth()->user()->name }}!</h1>
        <p>Ringkasan aktivitas kasir Â· {{ now()->format('d/m/Y') }}</p>
    </section>

    @if(session('success'))
        <div class="notice" role="status">{{ session('success') }}</div>
    @endif

    <section class="metrics" aria-label="Ringkasan kasir">
        <article class="metric">
            <div class="metric-heading">
                <h2>Pesanan Masuk</h2>
                <span class="metric-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 5h16v15H4z"></path>
                        <path d="M8 9h8M8 13h5"></path>
                        <path d="m8 3 4 2 4-2"></path>
                    </svg>
                </span>
            </div>
            <p data-metric="incoming-orders">{{ $incomingOrders }}</p>
        </article>
        <article class="metric">
            <div class="metric-heading">
                <h2>Menunggu Pembayaran</h2>
                <span class="metric-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                        <path d="M3 10h18M7 15h4"></path>
                    </svg>
                </span>
            </div>
            <p data-metric="pending-payments">{{ $pendingPayments }}</p>
        </article>
        <article class="metric">
            <div class="metric-heading">
                <h2>Transaksi Selesai Hari Ini</h2>
                <span class="metric-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M5 3h14v18l-3-2-4 2-4-2-3 2z"></path>
                        <path d="m8 11 2.5 2.5L16 8"></path>
                    </svg>
                </span>
            </div>
            <p data-metric="completed-sales">{{ $completedSales }}</p>
        </article>
        <article class="metric">
            <div class="metric-heading">
                <h2>Total Penjualan Hari Ini</h2>
                <span class="metric-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M15 8.5c-.6-.6-1.5-1-2.6-1-1.3 0-2.4.7-2.4 1.8 0 2.8 5 1.2 5 4 0 1.1-1.1 2-2.7 2-1.2 0-2.3-.4-3-1.1M12 5.5v13"></path>
                    </svg>
                </span>
            </div>
            <p data-metric="today-sales">Rp{{ number_format($todaySalesTotal, 0, ',', '.') }}</p>
        </article>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M4 4h16v16H4z"></path>
                <path d="M8 8h8M8 12h8M8 16h5"></path>
            </svg>
            <h2>Menu Kasir</h2>
        </div>
        <div class="menu-grid">
            <a class="menu-item" href="{{ route('kasir.sales.create') }}">ðŸ›’ Transaksi Baru<small>Cari dan pilih produk untuk pelanggan di toko.</small></a>
            <a class="menu-item" href="{{ route('kasir.orders.index', ['filter' => 'incoming']) }}">ðŸ“¦ Pesanan Masuk<small>Lihat pesanan online yang baru dibuat.</small></a>
            <a class="menu-item" href="{{ route('kasir.orders.index', ['filter' => 'pending']) }}">ðŸ’³ Menunggu Pembayaran<small>Lihat pesanan yang belum lunas.</small></a>
            <a class="menu-item" href="{{ route('kasir.orders.index', ['filter' => 'confirm']) }}">âœ… Konfirmasi Pesanan<small>Konfirmasi pembayaran COD di toko.</small></a>
            <a class="menu-item" href="{{ route('kasir.sales.index') }}">ðŸ§¾ Riwayat Transaksi<small>Buka transaksi kasir dan cetak ulang struk.</small></a>
            <a class="menu-item" href="{{ route('kasir.sales.index') }}">ðŸ–¨ï¸ Cetak Struk<small>Pilih transaksi dari riwayat untuk mencetak struk.</small></a>
        </div>
    </section>

    <div class="dashboard-grid">
        <section class="panel sales-panel" aria-labelledby="sales-chart-heading">
            <div class="panel-heading">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M4 19V5M4 19h17"></path>
                    <path d="m7 15 4-4 3 2 5-6"></path>
                </svg>
                <h2 id="sales-chart-heading">Grafik Penjualan 7 Hari</h2>
            </div>
            <p class="panel-description">Total transaksi toko yang selesai per hari.</p>
            <div class="sales-chart" role="list" aria-label="Penjualan per hari selama tujuh hari terakhir">
                @foreach($dailySales as $day)
                    <div class="sales-day" role="listitem" data-sales-date="{{ $day['date']->toDateString() }}" data-sales-amount="{{ number_format($day['total'], 2, '.', '') }}">
                        <span class="sales-value">Rp{{ number_format($day['total'], 0, ',', '.') }}</span>
                        <div class="sales-bar-track" aria-hidden="true">
                            <div class="sales-bar" style="height: {{ $day['height'] }}%"></div>
                        </div>
                        <span class="sales-date">{{ $day['date']->format('d/m') }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="panel" aria-labelledby="recent-transactions-heading">
            <div class="panel-heading">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M12 7v5l3 2"></path>
                </svg>
                <h2 id="recent-transactions-heading">Transaksi Terbaru</h2>
            </div>
            @if($recentTransactions->isEmpty())
                <p class="empty-state">Belum ada transaksi toko.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTransactions as $transaction)
                                <tr data-recent-order="{{ $transaction->order_number }}">
                                    <td><strong>{{ $transaction->order_number }}</strong><br><small>{{ $transaction->created_at->format('d/m H:i') }}</small></td>
                                    <td>{{ $transaction->customer_name }}</td>
                                    <td>Rp{{ number_format($transaction->total, 0, ',', '.') }}</td>
                                    <td><span class="status">{{ $transaction->status === 'completed' ? 'Selesai' : 'Diproses' }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            <div class="panel-action">
                <a class="button" href="{{ route('kasir.sales.index') }}">Lihat Riwayat Transaksi</a>
            </div>
        </section>

        <section class="panel" aria-labelledby="pending-orders-heading">
            <div class="panel-heading">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 3 2.8 20h18.4L12 3z"></path>
                    <path d="M12 9v5M12 17h.01"></path>
                </svg>
                <h2 id="pending-orders-heading">Pesanan Terbaru</h2>
                @if($pendingPayments > 0)
                    <span class="alert-count" aria-label="{{ $pendingPayments }} pesanan menunggu pembayaran atau konfirmasi">{{ $pendingPayments }}</span>
                @endif
            </div>
            @if($recentOrders->isEmpty())
                <p class="empty-state">Belum ada pesanan online.</p>
            @else
                <ul class="order-alerts">
                    @foreach($recentOrders as $order)
                        <li class="order-alert {{ $order->payment_status === 'pending' ? 'needs-attention' : '' }}" data-recent-order="{{ $order->order_number }}">
                            <div class="order-alert-top">
                                <strong>{{ $order->order_number }}</strong>
                                <span class="status">{{ $order->status === 'completed' ? 'Selesai' : ($order->status === 'processing' ? 'Diproses' : 'Pesanan baru') }}</span>
                            </div>
                            <p>
                                {{ $order->customer_name }} Â· Rp{{ number_format($order->total, 0, ',', '.') }}
                                <br>
                                <span class="status {{ $order->payment_status === 'paid' ? 'paid' : ($order->payment_method === 'COD' ? 'unpaid' : 'awaiting') }}">
                                    {{ $order->paymentStatusLabel() }}
                                </span>
                            </p>
                        </li>
                    @endforeach
                </ul>
            @endif
            <div class="panel-action">
                <a class="button" href="{{ route('kasir.orders.index', ['filter' => 'all']) }}">Lihat Semua Pesanan</a>
            </div>
        </section>
    </div>

    <div class="profile">
        @include('partials.account-profile')
    </div>
</main>
</body>
</html>
