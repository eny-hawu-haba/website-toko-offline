<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Checkout - Styles Squad</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8faff;
            color: #2f2c38;
        }

        .header {
            background: #4c3b74;
            color: white;
            padding: 20px 6%;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .back {
            color: white;
            text-decoration: none;
            font-size: 25px;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .container {
            width: 92%;
            max-width: 1200px;
            margin: 35px auto;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .page-title p {
            color: #777;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 25px;
            align-items: start;
        }

        .form-card,
        .summary-card {
            background: white;
            padding: 28px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        }

        .section-title {
            font-size: 20px;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            font-family: Arial, sans-serif;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #0369a1;
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .payment-options {
            display: grid;
            gap: 12px;
        }

        .payment-option {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 17px;
            border: 1px solid #ddd;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.2s;
        }

        .payment-option:hover {
            border-color: #0369a1;
            background: #f8faff;
        }

        .payment-option input {
            width: 18px;
            height: 18px;
            accent-color: #0369a1;
        }

        .payment-option strong {
            display: block;
            margin-bottom: 5px;
        }

        .payment-option small {
            color: #777;
            font-size: 13px;
        }

        .error {
            color: #0369a1;
            font-size: 13px;
            margin-top: 6px;
        }

        .summary-card h2 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .product-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .product-name {
            font-weight: 600;
        }

        .product-detail {
            color: #777;
            margin-top: 5px;
        }

        .total {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #ddd;
            font-size: 19px;
            font-weight: bold;
            color: #0369a1;
        }

        .submit-button {
            width: 100%;
            border: none;
            padding: 16px;
            margin-top: 25px;
            background: #4c3b74;
            color: white;
            font-size: 15px;
            font-weight: bold;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.2s;
        }

        .submit-button:hover {
            background: #0369a1;
        }

        .alert {
            background: #ede7f6;
            color: #075985;
            padding: 13px;
            border-radius: 9px;
            margin-bottom: 18px;
        }

        @media (max-width: 800px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .form-card,
            .summary-card {
                padding: 20px;
            }

            .page-title h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <a href="{{ route('keranjang') }}" class="back">â†</a>
    <div class="logo">STYLES SQUAD</div>
</header>

<main class="container">

    <div class="page-title">
        <h1>Checkout Pesanan</h1>
        <p>Lengkapi data pengiriman, lalu pilih pembayaran offline atau online.</p>
    </div>

    @if ($errors->any())
        <div class="alert">
            <strong>Periksa kembali data berikut:</strong>
            <ul style="padding-left:20px; margin-top:8px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.proses') }}" method="POST">
        @csrf

        <div class="checkout-layout">

            <section class="form-card">

                <h2 class="section-title">Informasi Pengiriman</h2>

                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama"
                           value="{{ old('nama') }}"
                           placeholder="Masukkan nama lengkap" required>
                    @error('nama')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email (Opsional)</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="contoh@email.com">
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nomor Handphone *</label>
                    <input type="tel" name="telepon"
                           value="{{ old('telepon') }}"
                           placeholder="08xxxxxxxxxx" required>
                    @error('telepon')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap *</label>
                    <textarea name="alamat"
                        placeholder="Masukkan nama jalan, desa/kelurahan, RT/RW, kecamatan, kabupaten/kota, provinsi, dan kode pos"
                        required>{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Metode Pembayaran *</label>

                    <div class="payment-options">

                        <label class="payment-option">
                            <input type="radio"
                                   name="metode_pembayaran"
                                   value="COD"
                                   {{ old('metode_pembayaran') == 'COD' ? 'checked' : '' }}
                                   required>
                            <div>
                                <strong>Bayar di Tempat (COD)</strong>
                                <small>Offline â€” bayar ketika pesanan diterima.</small>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input type="radio"
                                   name="metode_pembayaran"
                                   value="QRIS"
                                   {{ old('metode_pembayaran') == 'QRIS' ? 'checked' : '' }}>
                            <div>
                                <strong>QRIS</strong>
                                <small>Online â€” QRIS, konfirmasi pembayaran oleh toko.</small>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input type="radio"
                                   name="metode_pembayaran"
                                   value="Transfer Bank"
                                   {{ old('metode_pembayaran') == 'Transfer Bank' ? 'checked' : '' }}>
                            <div>
                                <strong>Transfer Bank</strong>
                                <small>Online â€” transfer bank, konfirmasi pembayaran oleh toko.</small>
                            </div>
                        </label>

                    </div>

                    @error('metode_pembayaran')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Catatan Pesanan (Opsional)</label>
                    <textarea name="catatan"
                              placeholder="Catatan tambahan">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="submit-button">
                    Buat Pesanan
                </button>

            </section>

            <aside class="summary-card">

                <h2>Ringkasan Pesanan</h2>

                @forelse ($cart as $item)

                    <div class="product-item">
                        <div>
                            <div class="product-name">
                                {{ $item['nama'] ?? 'Produk' }}
                            </div>

                            <div class="product-detail">
                                {{ $item['jumlah'] ?? 1 }} x
                                @if(($item['persentase_diskon'] ?? 0) > 0)
                                    <s>Rp{{ number_format($item['harga_asli'] ?? 0, 0, ',', '.') }}</s>
                                    Rp{{ number_format($item['harga'] ?? 0, 0, ',', '.') }}
                                    ({{ $item['nama_promo'] }} Â· Diskon {{ $item['persentase_diskon'] }}%)
                                @else
                                    Rp{{ number_format($item['harga'] ?? 0, 0, ',', '.') }}
                                @endif
                                Â· Ukuran {{ $item['ukuran'] ?? '-' }}
                            </div>
                        </div>

                        <strong>
                            Rp{{ number_format(($item['harga'] ?? 0) * ($item['jumlah'] ?? 1), 0, ',', '.') }}
                        </strong>
                    </div>

                @empty
                    <p>Keranjang masih kosong.</p>
                @endforelse

                <div class="total">
                    <span>Total Belanja</span>
                    <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>

            </aside>

        </div>
    </form>

</main>

</body>
</html>
