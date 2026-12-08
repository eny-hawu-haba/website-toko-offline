<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Riwayat Transaksi Kasir - Styles Squad</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f8faff; color: #2f2c38; font-family: Arial, sans-serif; }
        header { padding: 17px 5%; background: #4c3b74; color: #fff; display: flex; justify-content: space-between; align-items: center; gap: 14px; }
        header a { color: #fff; text-decoration: none; }
        nav { display: flex; flex-wrap: wrap; gap: 9px; }
        nav a, .button { padding: 10px 13px; border-radius: 7px; background: #0369a1; color: #fff; text-decoration: none; font-weight: 700; }
        nav a.secondary { background: #5b4b8a; }
        main { width: min(1050px, 92%); margin: 30px auto; }
        h1 { margin: 0 0 8px; }
        .muted { color: #676174; line-height: 1.5; }
        .transaction { margin-top: 15px; padding: 19px; border: 1px solid #e0f2fe; border-radius: 11px; background: #fff; box-shadow: 0 4px 16px #2f2c380a; }
        .heading, .line, .actions { display: flex; justify-content: space-between; align-items: center; gap: 14px; }
        .heading { padding-bottom: 12px; border-bottom: 1px solid #e0f2fe; }
        .line { padding-top: 12px; }
        .items { margin: 8px 0; }
        .pill { padding: 5px 9px; border-radius: 20px; background: #ede7f6; color: #075985; font-size: 12px; font-weight: 700; }
        .actions { justify-content: flex-end; margin-top: 14px; }
        .empty, .notice { margin-top: 16px; padding: 15px; border-radius: 8px; background: #fff; color: #676174; }
        .pagination { margin: 20px 0; }
        @media (max-width: 600px) {
            header, .heading, .line { align-items: flex-start; flex-direction: column; }
            .actions { justify-content: flex-start; }
        }
        @media print { header, .actions { display: none; } body { background: #fff; } }
    </style>
</head>
<body class="kasir-app-with-sidebar">
@include('partials.kasir-sidebar')
<main class="kasir-page-main">
    <h1>Riwayat Transaksi</h1>
    <p class="muted">Transaksi yang dibuat oleh akun kasir ini, dari yang terbaru.</p>

    @if(session('success'))
        <div class="notice" role="status">{{ session('success') }}</div>
    @endif

    @forelse($orders as $order)
        <article class="transaction">
            <div class="heading">
                <div>
                    <strong>{{ $order->order_number }}</strong>
                    <div class="muted">{{ $order->created_at->format('d/m/Y H:i') }} Â· {{ $order->customer_name }}</div>
                </div>
                <span class="pill">{{ $order->paymentStatusLabel() }}</span>
            </div>
            <div class="items">
                @foreach($order->items as $item)
                    <div class="line">
                        <span>{{ $item->product_name }} Â· Ukuran {{ $item->size ?? '-' }} Ã— {{ $item->quantity }}</span>
                        <span>Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="line">
                <strong>Total Â· Rp{{ number_format($order->total, 0, ',', '.') }}</strong>
                <span class="muted">Tunai diterima Rp{{ number_format($order->cash_received, 0, ',', '.') }} Â· Kembalian Rp{{ number_format($order->change_given, 0, ',', '.') }}</span>
            </div>
            <div class="actions">
                <a class="button" href="{{ route('kasir.sales.receipt', $order) }}">Lihat / Cetak Struk</a>
            </div>
        </article>
    @empty
        <div class="empty">Belum ada transaksi kasir.</div>
    @endforelse

    <div class="pagination">{{ $orders->links('vendor.pagination.kasir') }}</div>
</main>
</body>
</html>
