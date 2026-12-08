<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Pesanan Masuk - Styles Squad</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f8faff; color: #2f2c38; font-family: Arial, sans-serif; }
        header { padding: 17px 5%; background: #4c3b74; color: #fff; display: flex; justify-content: space-between; align-items: center; gap: 14px; }
        header a { color: #fff; text-decoration: none; }
        nav { display: flex; flex-wrap: wrap; gap: 9px; }
        nav a { padding: 10px 13px; border-radius: 7px; background: #5b4b8a; color: #fff; text-decoration: none; font-size: 14px; }
        nav a.active { background: #0369a1; }
        main { width: min(1100px, 92%); margin: 30px auto; }
        h1 { margin: 0 0 8px; }
        .muted { color: #676174; line-height: 1.5; }
        .filters { display: flex; flex-wrap: wrap; gap: 9px; margin: 18px 0; }
        .order { margin: 14px 0; padding: 19px; border: 1px solid #e0f2fe; border-radius: 11px; background: #fff; box-shadow: 0 4px 16px #2f2c380a; }
        .order-head, .line { display: flex; justify-content: space-between; gap: 15px; }
        .order-head { padding-bottom: 12px; border-bottom: 1px solid #e0f2fe; }
        .line { padding-top: 11px; }
        .pill { display: inline-block; padding: 5px 9px; border-radius: 20px; background: #ede7f6; color: #075985; font-size: 12px; font-weight: 700; }
        .pill.unpaid { background: #ede7f6; color: #075985; }
        .pill.awaiting { background: #ede7f6; color: #075985; }
        .pill.paid { background: #ede7f6; color: #4c3b74; }
        .confirm { margin-top: 14px; padding: 10px 14px; border: 0; border-radius: 7px; background: #0369a1; color: #fff; cursor: pointer; font-weight: 700; }
        .notice { margin-top: 15px; padding: 13px 15px; border-radius: 8px; background: #ede7f6; color: #4c3b74; }
        .empty { padding: 18px; border-radius: 9px; background: #fff; color: #676174; }
        .pagination { margin: 20px 0; }
        @media (max-width: 620px) { header, .order-head, .line { align-items: flex-start; flex-direction: column; } }
    </style>
</head>
<body class="kasir-app-with-sidebar">
@include('partials.kasir-sidebar')
<main class="kasir-page-main">
    <h1>Pesanan Pelanggan</h1>
    <p class="muted">Pesanan online dapat dilihat kasir. Pembayaran COD bisa dikonfirmasi setelah diterima di toko.</p>

    @if(session('success'))
        <div class="notice" role="status">{{ session('success') }}</div>
    @endif

    <nav class="filters" aria-label="Filter pesanan">
        <a class="{{ $filter === 'all' ? 'active' : '' }}" href="{{ route('kasir.orders.index', ['filter' => 'all']) }}">Semua Pesanan</a>
        <a class="{{ $filter === 'incoming' ? 'active' : '' }}" href="{{ route('kasir.orders.index', ['filter' => 'incoming']) }}">Pesanan Masuk</a>
        <a class="{{ $filter === 'pending' ? 'active' : '' }}" href="{{ route('kasir.orders.index', ['filter' => 'pending']) }}">Menunggu Pembayaran</a>
        <a class="{{ $filter === 'confirm' ? 'active' : '' }}" href="{{ route('kasir.orders.index', ['filter' => 'confirm']) }}">Konfirmasi COD</a>
    </nav>

    @forelse($orders as $order)
        <article class="order">
            <div class="order-head">
                <div>
                    <strong>{{ $order->order_number }}</strong>
                    <div class="muted">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div>
                    <span class="pill">{{ $order->status }}</span>
                    <span class="pill {{ $order->payment_status === 'paid' ? 'paid' : ($order->payment_method === 'COD' ? 'unpaid' : 'awaiting') }}">{{ $order->paymentStatusLabel() }}</span>
                </div>
            </div>
            <p><strong>{{ $order->customer_name }}</strong> Â· {{ $order->customer_phone }}</p>
            @foreach($order->items as $item)
                <div class="line">
                    <span>{{ $item->product_name }} Â· Ukuran {{ $item->size ?? '-' }} Ã— {{ $item->quantity }}</span>
                    <span>Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                </div>
            @endforeach
            <div class="line">
                <strong>{{ $order->payment_method }}</strong>
                <strong>Total: Rp{{ number_format($order->total, 0, ',', '.') }}</strong>
            </div>
            @if($order->payment_method === 'COD' && $order->payment_status !== 'paid')
                <form method="POST" action="{{ route('kasir.orders.confirm', $order) }}">
                    @csrf
                    @method('PATCH')
                    <button class="confirm" type="submit">Konfirmasi pembayaran COD</button>
                </form>
            @endif
        </article>
    @empty
        <div class="empty">Tidak ada pesanan pada filter ini.</div>
    @endforelse

    <div class="pagination">{{ $orders->links('vendor.pagination.kasir') }}</div>
</main>
</body>
</html>
