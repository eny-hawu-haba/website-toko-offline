<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Keranjang Belanja | Styles Squad</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f8faff; color: #2f2c38; font-family: Arial, sans-serif; }
        header { height: 75px; padding: 0 6%; display: flex; align-items: center; gap: 20px; background: #4c3b74; color: white; }
        header a { color: white; text-decoration: none; }
        .back { font-size: 30px; }
        .logo { font-size: 22px; font-weight: 800; }
        .logo span { color: #38bdf8; }
        main { width: 92%; max-width: 1150px; min-height: 430px; margin: 40px auto; }
        h1 { margin-bottom: 25px; }
        .alert { padding: 14px 16px; margin-bottom: 18px; border-radius: 8px; }
        .success { background: #ede7f6; color: #4c3b74; }
        .error { background: #ede7f6; color: #075985; }
        .layout { display: grid; grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr); gap: 24px; align-items: start; }
        .items { display: grid; gap: 16px; }
        .item, .summary, .empty { padding: 20px; border-radius: 13px; background: white; box-shadow: 0 4px 15px #00000008; }
        .item { display: grid; grid-template-columns: 110px minmax(0, 1fr) 100px; gap: 18px; align-items: center; }
        .photo { width: 110px; height: 120px; border-radius: 9px; object-fit: cover; background: #eee; }
        .item h2 { margin: 0 0 7px; font-size: 18px; }
        .category { margin: 0 0 8px; color: #777; font-size: 13px; }
        .price { margin: 0 0 14px; color: #0369a1; font-size: 17px; font-weight: 700; }
        .price-original { margin: 0 0 3px; color: #777; font-size: 13px; }
        .discount-badge { display: inline-block; margin-left: 6px; padding: 3px 6px; border-radius: 999px; background: #ede7f6; color: #4c3b74; font-size: 11px; vertical-align: middle; }
        .edit-fields { display: flex; flex-wrap: wrap; gap: 10px; align-items: end; }
        label { display: block; margin-bottom: 5px; font-size: 12px; font-weight: 700; }
        select, input { min-height: 38px; padding: 8px; border: 1px solid #ddd; border-radius: 7px; background: white; }
        input { width: 90px; }
        button, .button { display: inline-block; padding: 10px 13px; border: 0; border-radius: 7px; text-decoration: none; font-weight: 700; cursor: pointer; }
        .save { background: #0369a1; color: white; }
        .delete { background: #ede7f6; color: #075985; }
        .delete-form { text-align: center; }
        .summary h2 { margin-top: 0; }
        .row { display: flex; justify-content: space-between; gap: 10px; margin: 15px 0; color: #555; }
        .total { padding-top: 16px; border-top: 1px solid #eee; color: #0369a1; font-size: 18px; font-weight: 700; }
        .checkout, .shop { display: block; width: 100%; margin-top: 12px; padding: 14px; border-radius: 8px; background: #4c3b74; color: white; text-align: center; text-decoration: none; font-weight: 700; }
        .shop { background: #0369a1; }
        .clear { width: 100%; margin-top: 12px; padding: 12px; border: 1px solid #0369a1; border-radius: 8px; background: white; color: #0369a1; cursor: pointer; }
        .empty { padding: 55px 20px; text-align: center; }
        .empty p { color: #777; }
        footer { margin-top: 55px; padding: 22px; background: #4c3b74; color: white; text-align: center; }
        @media(max-width: 820px) { .layout { grid-template-columns: 1fr; } }
        @media(max-width: 560px) { main { width: 94%; margin: 28px auto; } .item { grid-template-columns: 78px minmax(0,1fr); gap: 13px; padding: 14px; } .photo { width: 78px; height: 90px; } .delete-form { grid-column: 2; text-align: left; } }
    </style>
</head>
<body>
<header>
    <a href="{{ route('produk') }}" class="back" aria-label="Kembali ke produk">â†</a>
    <a href="{{ route('home') }}" class="logo">STYLES <span>SQUAD</span></a>
</header>

<main>
    <h1>Keranjang Belanja ðŸ›’</h1>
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

    @if(count($items) > 0)
        <div class="layout">
            <section class="items" aria-label="Daftar belanja">
                @foreach($items as $id => $item)
                    <article class="item">
                        @if($item['product']->photoUrl())
                            <img class="photo" src="{{ $item['product']->photoUrl() }}" alt="{{ $item['product']->nama }}">
                        @else
                            <div class="photo" role="img" aria-label="Foto belum tersedia"></div>
                        @endif
                        <div>
                            <p class="category">{{ $item['product']->kategori }}</p>
                            <h2>{{ $item['product']->nama }}</h2>
                            @if($item['product']->isOnPromo())
                                <p class="price-original"><s>Rp{{ number_format($item['product']->harga, 0, ',', '.') }}</s></p>
                                <p class="price">
                                    Rp{{ number_format($item['product']->hargaPromo(), 0, ',', '.') }}
                                    <span class="discount-badge">{{ $item['product']->promoAktif->nama }} Â· Diskon {{ $item['product']->promoAktif->persentase_diskon }}%</span>
                                </p>
                            @else
                                <p class="price">Rp{{ number_format($item['product']->harga, 0, ',', '.') }}</p>
                            @endif
                            <form action="{{ route('keranjang.update', $id) }}" method="POST" class="edit-fields">
                                @csrf
                                @method('PUT')
                                <div>
                                    <label for="size-{{ $loop->index }}">Ukuran</label>
                                    <select id="size-{{ $loop->index }}" name="ukuran" required>
                                        @foreach($item['sizes'] as $size)
                                            <option value="{{ $size }}" @selected($size === $item['ukuran'])>{{ $item['product']->sizeLabel($size) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="quantity-{{ $loop->index }}">Jumlah</label>
                                    <input id="quantity-{{ $loop->index }}" type="number" name="jumlah" min="1" max="{{ min(max($item['product']->stok, 1), 99) }}" value="{{ $item['jumlah'] }}" required>
                                </div>
                                <button type="submit" class="save">Perbarui</button>
                            </form>
                        </div>
                        <form action="{{ route('keranjang.hapus', $id) }}" method="POST" class="delete-form" onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete">Hapus</button>
                        </form>
                    </article>
                @endforeach
            </section>

            <aside class="summary">
                <h2>Ringkasan Belanja</h2>
                <div class="row"><span>Total item</span><strong>{{ collect($items)->sum('jumlah') }}</strong></div>
                <div class="row total"><span>Total harga</span><span>Rp{{ number_format($total, 0, ',', '.') }}</span></div>
                <a href="{{ route('checkout') }}" class="checkout">Lanjut ke Checkout</a>
                <a href="{{ route('produk') }}" class="shop">Tambah Produk</a>
                <form action="{{ route('keranjang.kosongkan') }}" method="POST" onsubmit="return confirm('Kosongkan seluruh keranjang?')">
                    @csrf
                    @method('DELETE')
                    <button class="clear" type="submit">Kosongkan Keranjang</button>
                </form>
            </aside>
        </div>
    @else
        <div class="empty">
            <h2>Keranjang masih kosong</h2>
            <p>Pilih produk dan ukuran yang sesuai untuk mulai berbelanja.</p>
            <a href="{{ route('produk') }}" class="shop" style="max-width:260px;margin:20px auto 0;">Lihat Produk</a>
        </div>
    @endif
</main>

<footer>Â© 2026 Styles Squad Â· Gaya Kamu, Cerita Kamu.</footer>
</body>
</html>
