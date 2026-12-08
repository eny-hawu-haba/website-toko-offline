<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Pembayaran QRIS | Styles Squad</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; min-height: 100vh; display: grid; place-items: center; background: #f8faff; font-family: Arial, sans-serif; color: #4c3b74; }
        main { width: min(100%, 560px); padding: 32px; border-radius: 16px; background: white; box-shadow: 0 8px 28px #0000000d; }
        h1 { margin-top: 0; color: #0369a1; }
        .notice { margin: 20px 0; padding: 16px; border-radius: 9px; background: #f0f7ff; color: #075985; line-height: 1.6; }
        .row { display: flex; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px solid #eee; }
        button, a { display: inline-block; margin-top: 20px; padding: 13px 18px; border: 0; border-radius: 8px; background: #0369a1; color: white; text-decoration: none; font-weight: 700; cursor: pointer; }
        a { background: #eee; color: #4c3b74; margin-left: 8px; }
    </style>
</head>
<body>
<main>
    <h1>Pembayaran QRIS</h1>
    <p>Pesanan <strong>{{ $order->order_number }}</strong> berhasil dibuat.</p>
    <div class="row"><span>Total pembayaran</span><strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong></div>
    <div class="notice">
        QRIS toko belum terhubung ke penyedia pembayaran. Hubungi toko untuk menerima kode QR dan pembayaran Anda akan dikonfirmasi secara manual.
    </div>
    <form action="{{ route('pembayaran.qris.konfirmasi') }}" method="POST">
        @csrf
        <button type="submit">Lanjutkan ke ringkasan pesanan</button>
        <a href="{{ route('home') }}">Beranda</a>
    </form>
</main>
</body>
</html>
