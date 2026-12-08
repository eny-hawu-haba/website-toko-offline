<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Struk Pesanan {{ $order->order_number }} | Styles Squad</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 25px; background: #eee; color: #4c3b74; font-family: "Courier New", monospace; }
        .receipt { width: 360px; max-width: 100%; margin: auto; padding: 22px; background: white; font-size: 13px; }
        .logo, .center { text-align: center; }
        .logo { font: bold 22px Arial, sans-serif; color: #0369a1; }
        .muted { color: #666; }
        hr { border: 0; border-top: 1px dashed #888; margin: 14px 0; }
        .row { display: flex; justify-content: space-between; gap: 12px; margin: 8px 0; }
        .row span:last-child { text-align: right; overflow-wrap: anywhere; }
        .item { margin: 12px 0; }
        .status { margin: 12px 0; padding: 10px; border-radius: 6px; background: #ede7f6; color: #075985; text-align: center; font-weight: bold; }
        .address { overflow-wrap: anywhere; line-height: 1.5; }
        .total { font-weight: bold; font-size: 15px; }
        .buttons { width: 360px; max-width: 100%; margin: 15px auto; display: flex; gap: 10px; }
        button, a { flex: 1; padding: 12px; border: 0; border-radius: 6px; text-align: center; text-decoration: none; font-size: 14px; cursor: pointer; }
        button { background: #0369a1; color: white; }
        a { background: #ddd; color: #4c3b74; }
        @media print { @page { size: 80mm auto; margin: 0; } body { padding: 0; background: white; } .receipt { width: 72mm; } .buttons { display: none; } }
    </style>
</head>
<body>
<main class="receipt">
    <div class="logo">STYLES SQUAD</div>
    <p class="center muted">FASHION STORE Â· SABU RAIJUA - NTT</p>
    <hr>
    <h3 class="center">STRUK PEMBAYARAN</h3>
    <div class="row"><span>No. pesanan</span><span>{{ $order->order_number }}</span></div>
    <div class="row"><span>Tanggal (WITA)</span><span>{{ $order->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') }}</span></div>
    <div class="row"><span>Nama</span><span>{{ $order->customer_name }}</span></div>
    @if($order->sales_channel === 'in_store')
        <div class="row"><span>Kasir</span><span>{{ $order->cashier?->name ?? '-' }}</span></div>
    @else
        @if($order->customer_email)
            <div class="row"><span>Email</span><span>{{ $order->customer_email }}</span></div>
        @endif
        @if($order->customer_phone)
            <div class="row"><span>No. HP</span><span>{{ $order->customer_phone }}</span></div>
        @endif
        @if($order->shipping_address)
            <div class="address"><strong>Alamat pengiriman:</strong><br>{{ $order->shipping_address }}</div>
        @endif
    @endif
    @if($order->notes)
        <div class="address"><strong>Catatan:</strong> {{ $order->notes }}</div>
    @endif
    <div class="status">
        {{ $order->sales_channel !== 'in_store' && $order->payment_method === 'COD' ? 'Telah Dibayar' : $order->paymentStatusLabel() }}
    </div>
    <div class="row"><span>Pembayaran</span><span>{{ $order->payment_method }}</span></div>
    @if($order->sales_channel === 'in_store')
        <div class="row"><span>Uang diterima</span><span>Rp{{ number_format($order->cash_received, 0, ',', '.') }}</span></div>
        <div class="row"><span>Kembalian</span><span>Rp{{ number_format($order->change_given, 0, ',', '.') }}</span></div>
    @else
        <p class="muted center">
            {{ $order->payment_method === 'COD' ? 'Pembayaran COD telah dibayar.' : $order->paymentStatusDescription() }}
        </p>
    @endif
    <hr>
    @foreach($order->items as $item)
        <div class="item">
            <div>{{ $item->product_name }}</div>
            <div class="row">
                <span>Ukuran {{ $item->size ?? '-' }} Â· {{ $item->quantity }} x Rp{{ number_format($item->price, 0, ',', '.') }}</span>
                <span>Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
            </div>
        </div>
    @endforeach
    <hr>
    <div class="row total"><span>TOTAL</span><span>Rp{{ number_format($order->total, 0, ',', '.') }}</span></div>
    <hr>
    <p class="center">Terima kasih telah berbelanja di Styles Squad.</p>
</main>
<div class="buttons">
    <button onclick="window.print()">Cetak Struk</button>
    @if($order->sales_channel === 'in_store')
        <a href="{{ route('kasir.sales.index') }}">Kembali ke riwayat</a>
    @else
        <a href="{{ route('home') }}">Kembali ke beranda</a>
    @endif
</div>
</body>
</html>
