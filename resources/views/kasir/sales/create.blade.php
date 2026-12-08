<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Transaksi Baru - Styles Squad</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f8faff; color: #2f2c38; font-family: Arial, sans-serif; }
        button, input, select { font: inherit; }
        .workspace { min-height: calc(100vh - 64px); padding: 28px clamp(18px, 4vw, 46px) 48px; }
        .content { width: min(1120px, 100%); margin: 0 auto; }
        h1 { margin: 0 0 7px; font-size: clamp(24px, 3vw, 31px); }
        .subtitle { margin: 0 0 22px; color: #6b6576; line-height: 1.5; }
        .alert { padding: 12px 14px; margin: 12px 0; border-radius: 8px; }
        .success { background: #ede7f6; color: #4c3b74; }
        .error { background: #ede7f6; color: #075985; }
        .panel { overflow: hidden; margin: 16px 0; border: 1px solid #e0f2fe; border-radius: 12px; background: #fff; box-shadow: 0 4px 16px #4c3b740a; }
        .panel-heading { padding: 17px 19px; border-bottom: 1px solid #e0f2fe; }
        .panel-heading h2 { margin: 0; font-size: 18px; }
        .panel-body { padding: 18px 19px; }
        .search-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .search-form { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 8px; align-items: end; }
        .field { min-width: 0; }
        .field label { display: block; margin-bottom: 7px; color: #6b6576; font-size: 13px; font-weight: 700; }
        input, select { width: 100%; min-width: 0; padding: 10px 11px; border: 1px solid #e0f2fe; border-radius: 7px; background: #fff; color: #2f2c38; }
        input:focus, select:focus { outline: 3px solid #ede7f6; border-color: #5b4b8a; }
        .button { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 14px; border: 0; border-radius: 7px; background: #0369a1; color: #fff; cursor: pointer; text-decoration: none; font-weight: 700; white-space: nowrap; }
        .button:hover { background: #4c3b74; }
        .button.secondary { border: 1px solid #e0f2fe; background: #fff; color: #4c3b74; }
        .button.secondary:hover { background: #f8faff; }
        .button.danger { padding: 8px 11px; background: #ede7f6; color: #075985; }
        .button.danger:hover { background: #e0f2fe; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 11px; border-bottom: 1px solid #e0f2fe; text-align: left; vertical-align: middle; }
        th { background: #f8faff; color: #6b6576; font-size: 11px; letter-spacing: .04em; text-transform: uppercase; }
        td { font-size: 14px; }
        .product-name { display: block; margin-bottom: 4px; font-weight: 700; }
        .muted { color: #6b6576; font-size: 12px; }
        .price { color: #0369a1; font-weight: 800; white-space: nowrap; }
        .add-form { display: grid; grid-template-columns: minmax(86px, 1fr) 76px auto; gap: 7px; align-items: center; min-width: 300px; }
        .add-form select, .add-form input { padding: 8px; font-size: 13px; }
        .add-form .button { padding: 8px 10px; font-size: 13px; }
        .empty { padding: 20px; border-radius: 8px; background: #f8faff; color: #6b6576; text-align: center; }
        .pagination { padding: 14px 18px; }
        .cart-count { display: inline-block; margin-left: 7px; padding: 4px 9px; border-radius: 20px; background: #ede7f6; color: #0369a1; font-size: 12px; font-weight: 700; }
        .cart-table { min-width: 760px; }
        .cart-table input { width: 75px; padding: 7px; }
        .inline-form { display: flex; align-items: center; gap: 6px; }
        .inline-form .button { padding: 8px 10px; font-size: 12px; }
        .stock-warning { display: block; margin-top: 5px; color: #075985; font-size: 12px; }
        .payment-layout { display: grid; grid-template-columns: minmax(0, 1fr) minmax(240px, .7fr); gap: 18px; align-items: end; }
        .payment-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px; }
        .total-card { padding: 15px 17px; border: 1px solid #e0f2fe; border-radius: 9px; background: #f8faff; }
        .total-card span { display: block; color: #6b6576; font-size: 13px; }
        .total-card strong { display: block; margin-top: 4px; color: #0369a1; font-size: 23px; }
        .change-preview { margin-top: 8px; color: #4c3b74; font-size: 13px; font-weight: 700; }
        .payment-action { display: flex; justify-content: flex-end; margin-top: 15px; }
        .payment-action .button { min-width: 210px; }
        .button:disabled { background: #a8a3b8; cursor: not-allowed; }
        dialog { width: min(500px, calc(100% - 28px)); padding: 0; border: 0; border-radius: 16px; color: #2f2c38; box-shadow: 0 24px 70px #4c3b7440; }
        dialog::backdrop { background: #4c3b7480; backdrop-filter: blur(2px); }
        .modal { padding: 27px 28px 23px; }
        .modal-close { position: absolute; top: 12px; right: 14px; padding: 5px 9px; border: 0; background: transparent; color: #6b6576; cursor: pointer; font-size: 22px; }
        .modal-icon { display: grid; width: 52px; height: 52px; margin: 0 auto 12px; place-items: center; border-radius: 15px; background: #ede7f6; color: #0369a1; font-size: 25px; }
        .modal h2, .modal-copy { text-align: center; }
        .modal h2 { margin: 0 0 7px; font-size: 21px; }
        .modal-copy { margin: 0 0 18px; color: #6b6576; font-size: 13px; line-height: 1.5; }
        .payment-summary { padding: 10px 15px; border: 1px solid #ede7f6; border-radius: 10px; background: #f8faff; }
        .summary-row { display: flex; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px solid #ede7f6; color: #6b6576; font-size: 13px; }
        .summary-row:last-child { border-bottom: 0; }
        .summary-row strong { color: #2f2c38; text-align: right; }
        .summary-row.total-row { color: #0369a1; font-weight: 800; }
        .summary-row.total-row strong { color: #0369a1; font-size: 18px; }
        .modal-actions { display: flex; justify-content: center; gap: 10px; margin-top: 20px; }
        @media (max-width: 900px) {
            .workspace { margin-left: 0; padding-top: 22px; }
        }
        @media (max-width: 640px) {
            .search-grid, .payment-layout, .payment-fields { grid-template-columns: 1fr; }
            .panel-body { padding: 14px; }
            .panel-heading { padding: 15px 14px; }
            .payment-action .button { width: 100%; }
            .modal { padding: 24px 18px 18px; }
            .modal-actions { flex-direction: column-reverse; }
            .modal-actions .button { width: 100%; }
        }
    </style>
</head>
<body class="kasir-app-with-sidebar">
@include('partials.kasir-sidebar')

    <main class="workspace kasir-page-main">
        <div class="content">
            <h1>Transaksi Baru</h1>
            <p class="subtitle">Masukkan barang ke keranjang, lalu lanjutkan pembayaran.</p>

            @if(session('success'))
                <div class="alert success" role="status">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert error" role="alert">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert error" role="alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <section id="add-items" class="panel" aria-labelledby="add-items-heading">
                <div class="panel-heading">
                    <h2 id="add-items-heading">Tambah Barang</h2>
                </div>
                <div class="panel-body">
                    <div class="search-grid">
                        <form class="search-form" method="GET" action="{{ route('kasir.sales.create') }}">
                            <div class="field">
                                <label for="barcode">Scan kode barang</label>
                                <input id="barcode" type="search" name="kode" value="{{ $barcode }}" placeholder="Scan atau ketik kode produk" autocomplete="off">
                            </div>
                            <button class="button" type="submit">Cari Barang</button>
                        </form>
                        <form class="search-form" method="GET" action="{{ route('kasir.sales.create') }}">
                            <div class="field">
                                <label for="product-search">Cari berdasarkan nama</label>
                                <input id="product-search" type="search" name="cari" value="{{ $search }}" placeholder="Nama atau merek produk">
                            </div>
                            <button class="button" type="submit">Cari Barang</button>
                        </form>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Stok</th>
                                <th>Harga</th>
                                <th>Pilih ukuran & jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td>
                                        <span class="product-name">{{ $product->nama }}</span>
                                        <span class="muted">{{ $product->kode_produk }} Â· {{ $product->kategori }}</span>
                                    </td>
                                    <td>{{ $product->stok }}</td>
                                    <td class="price">Rp{{ number_format($product->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <form class="add-form" method="POST" action="{{ route('kasir.cart.store') }}">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <select name="ukuran" aria-label="Ukuran {{ $product->nama }}" required>
                                                @foreach($product->availableSizes() as $size)
                                                    <option value="{{ $size }}">{{ $product->sizeLabel($size) }}</option>
                                                @endforeach
                                            </select>
                                            <input type="number" name="jumlah" min="1" max="{{ $product->stok }}" value="1" aria-label="Jumlah {{ $product->nama }}" required>
                                            <button class="button" type="submit">Tambah</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="empty">
                                            @if($barcode !== '')
                                                Kode barang {{ $barcode }} tidak ditemukan atau stoknya habis.
                                            @else
                                                Produk aktif yang cocok tidak ditemukan atau stoknya habis.
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pagination">{{ $products->links('vendor.pagination.kasir') }}</div>
            </section>

            <section class="panel" aria-labelledby="cart-heading">
                <div class="panel-heading">
                    <h2 id="cart-heading">Keranjang Belanja <span class="cart-count">{{ $cartItemCount }} item</span></h2>
                </div>
                <div class="table-wrap">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cartLines as $line)
                                <tr>
                                    <td>
                                        <span class="product-name">{{ $line['product']->nama }}</span>
                                        <span class="muted">Ukuran {{ $line['size'] }}</span>
                                        @if($line['quantity'] > $line['product']->stok)
                                            <span class="stock-warning">Stok tersisa {{ $line['product']->stok }}. Perbarui jumlah sebelum bayar.</span>
                                        @endif
                                    </td>
                                    <td>Rp{{ number_format($line['product']->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <form class="inline-form" method="POST" action="{{ route('kasir.cart.update') }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="product_id" value="{{ $line['product']->id }}">
                                            <input type="hidden" name="ukuran" value="{{ $line['size'] }}">
                                            <input type="number" name="jumlah" value="{{ $line['quantity'] }}" min="1" max="{{ $line['product']->stok }}" aria-label="Jumlah {{ $line['product']->nama }}">
                                            <button class="button" type="submit">Ubah</button>
                                        </form>
                                    </td>
                                    <td class="price">Rp{{ number_format($line['subtotal'], 0, ',', '.') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('kasir.cart.destroy') }}">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="product_id" value="{{ $line['product']->id }}">
                                            <input type="hidden" name="ukuran" value="{{ $line['size'] }}">
                                            <button class="button danger" type="submit">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5"><div class="empty">Keranjang masih kosong. Cari barang untuk memulai transaksi.</div></td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="panel-body">
                    <div class="payment-layout">
                        <form id="payment-form" method="POST" action="{{ route('kasir.sales.store') }}">
                            @csrf
                            <div class="payment-fields">
                                <div class="field">
                                    <label for="customer-name">Nama pelanggan (opsional)</label>
                                    <input id="customer-name" type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" maxlength="255" placeholder="Pelanggan Toko">
                                </div>
                                <div class="field">
                                    <label for="cash-received">Uang dibayar (Rp)</label>
                                    <input id="cash-received" type="number" name="cash_received" value="{{ old('cash_received') }}" min="0" step="0.01" inputmode="decimal" required>
                                </div>
                            </div>
                            <div class="change-preview" aria-live="polite">Kembalian: <span id="change-preview">Rp0</span></div>
                            <div class="payment-action">
                                <button id="open-confirmation" class="button" type="button" @disabled($cartLines === [])>Konfirmasi Pembayaran</button>
                            </div>
                        </form>

                        <div class="total-card" id="cart-total" data-total="{{ $cartTotal }}" data-item-count="{{ $cartItemCount }}">
                            <span>Total belanja</span>
                            <strong>Rp{{ number_format($cartTotal, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

<dialog id="payment-dialog" aria-labelledby="payment-dialog-title">
    <div class="modal">
        <button class="modal-close" id="close-confirmation" type="button" aria-label="Tutup">Ã—</button>
        <div class="modal-icon" aria-hidden="true">â–£</div>
        <h2 id="payment-dialog-title">Konfirmasi Pembayaran</h2>
        <p class="modal-copy">Pastikan jumlah pembayaran sudah sesuai sebelum transaksi disimpan.</p>
        <div class="payment-summary">
            <div class="summary-row">
                <span>Jumlah item</span>
                <strong id="summary-item-count">{{ $cartItemCount }} item</strong>
            </div>
            <div class="summary-row total-row">
                <span>Total belanja</span>
                <strong id="summary-total">Rp{{ number_format($cartTotal, 0, ',', '.') }}</strong>
            </div>
            <div class="summary-row">
                <span>Uang dibayar</span>
                <strong id="summary-paid">Rp0</strong>
            </div>
            <div class="summary-row">
                <span>Kembalian</span>
                <strong id="summary-change">Rp0</strong>
            </div>
        </div>
        <div class="modal-actions">
            <button class="button secondary" id="review-payment" type="button">Periksa Lagi</button>
            <button class="button" id="confirm-payment" type="submit" form="payment-form" @disabled($cartLines === [])>âœ“ Konfirmasi &amp; Bayar</button>
        </div>
    </div>
</dialog>

<script>
    const totalCard = document.getElementById('cart-total');
    const cashInput = document.getElementById('cash-received');
    const changePreview = document.getElementById('change-preview');
    const paymentDialog = document.getElementById('payment-dialog');
    const confirmButton = document.getElementById('confirm-payment');
    const formatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    });

    function updatePaymentSummary() {
        const total = Number(totalCard.dataset.total);
        const received = Number(cashInput.value) || 0;
        const difference = received - total;
        const hasEnoughCash = received >= total;
        const change = hasEnoughCash ? formatter.format(difference) : `Kurang ${formatter.format(Math.abs(difference))}`;

        changePreview.textContent = change;
        document.getElementById('summary-total').textContent = formatter.format(total);
        document.getElementById('summary-paid').textContent = formatter.format(received);
        document.getElementById('summary-change').textContent = change;
        document.getElementById('summary-item-count').textContent = `${totalCard.dataset.itemCount} item`;
        confirmButton.disabled = !hasEnoughCash || totalCard.dataset.itemCount === '0';
    }

    document.getElementById('open-confirmation').addEventListener('click', () => {
        updatePaymentSummary();
        paymentDialog.showModal();
    });
    document.getElementById('close-confirmation').addEventListener('click', () => paymentDialog.close());
    document.getElementById('review-payment').addEventListener('click', () => paymentDialog.close());
    paymentDialog.addEventListener('click', (event) => {
        if (event.target === paymentDialog) {
            paymentDialog.close();
        }
    });
    cashInput.addEventListener('input', updatePaymentSummary);
    updatePaymentSummary();
</script>
</body>
</html>
