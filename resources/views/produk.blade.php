<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Produk | Styles Squad</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f8faff; color: #2f2c38; font-family: Arial, sans-serif; }
        header { height: 75px; padding: 0 5%; display: flex; align-items: center; gap: 22px; background: #4c3b74; color: white; }
        header a { color: white; text-decoration: none; }
        .back { font-size: 30px; }
        .logo { font-size: 24px; font-weight: 800; letter-spacing: 1px; }
        .logo span { color: #38bdf8; }
        .cart-link { position: relative; display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; margin-left: auto; border-radius: 50%; background: #0369a1; }
        .cart-link svg { width: 24px; height: 24px; }
        .cart-count { position: absolute; top: -5px; right: -5px; min-width: 20px; height: 20px; padding: 0 5px; border-radius: 999px; background: #ef4444; color: white; font-size: 12px; font-weight: 700; line-height: 20px; text-align: center; }
        main { min-height: calc(100vh - 150px); padding: 55px 7%; }
        .heading { margin-bottom: 35px; text-align: center; }
        .heading h1 { margin: 0 0 10px; font-size: 34px; }
        .heading h1 span, .price { color: #0369a1; }
        .heading p, .category, .stock { color: #777; }
        .filters { display: flex; flex-wrap: wrap; gap: 10px; max-width: 900px; margin: 0 auto 28px; }
        .filters input, .filters select { min-height: 44px; padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px; background: white; }
        .filters input { flex: 1 1 250px; }
        .filters select { flex: 1 1 180px; }
        .filters button { width: auto; min-width: 110px; }
        .filter-reset { display: flex; align-items: center; padding: 0 8px; color: #0369a1; }
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
        .notice { max-width: 900px; margin: 0 auto 24px; padding: 13px 16px; border-radius: 8px; }
        .success { background: #ede7f6; color: #4c3b74; }
        .errors { background: #ede7f6; color: #075985; }
        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; max-width: 1200px; margin: auto; }
        .product { position: relative; overflow: hidden; border-radius: 15px; background: white; box-shadow: 0 6px 22px #0000000c; }
        .photo { width: 100%; height: 250px; object-fit: cover; background: #eee; }
        .info { padding: 20px; }
        .category { margin: 0 0 8px; font-size: 13px; }
        .info h2 { margin: 0 0 10px; font-size: 19px; }
        .price { margin: 0 0 7px; font-size: 21px; font-weight: 700; }
        .price-original { margin: 0 0 3px; color: #777; font-size: 14px; }
        .discount-badge { display: inline-block; margin-left: 6px; padding: 4px 7px; border-radius: 999px; background: #ede7f6; color: #4c3b74; font-size: 12px; vertical-align: middle; }
        .stock { margin: 0 0 17px; font-size: 13px; }
        .product-meta { margin: 4px 0; color: #666; font-size: 13px; }
        .product-description { margin: 8px 0; color: #555; font-size: 14px; line-height: 1.45; }
        .out-of-stock { color: #075985; font-weight: 700; }
        button { width: 100%; padding: 13px; border: 0; border-radius: 8px; background: #4c3b74; color: white; font-weight: 700; cursor: pointer; }
        button:hover { background: #0369a1; }
        .product-actions { display: flex; gap: 8px; }
        .product-actions button { width: auto; }
        .product-actions button:disabled { opacity: .55; cursor: not-allowed; }
        .cart-icon-button { display: flex; flex: 0 0 48px; align-items: center; justify-content: center; padding: 12px; background: #0369a1; }
        .cart-icon-button svg { width: 22px; height: 22px; }
        .buy-now-button { flex: 1; }
        .empty { max-width: 700px; margin: 0 auto; padding: 45px 20px; border-radius: 14px; background: white; text-align: center; color: #666; }
        footer { padding: 25px; background: #4c3b74; color: white; text-align: center; }
        @media(max-width: 850px) { .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media(max-width: 580px) { header { padding: 0 18px; } .logo { font-size: 19px; } .cart-link { width: 42px; height: 42px; } main { padding: 40px 5%; } .heading h1 { font-size: 27px; } .grid { grid-template-columns: 1fr; } .photo { height: 290px; } }
    </style>
</head>
<body>
<header>
    <a href="{{ route('home') }}" class="back" aria-label="Kembali ke beranda">â†</a>
    <a href="{{ route('home') }}" class="logo">STYLES <span>SQUAD</span></a>
    <a href="{{ route('keranjang') }}" class="cart-link" aria-label="Keranjang Belanja{{ $cartCount > 0 ? ', '.$cartCount.' barang' : '' }}" title="Keranjang Belanja">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
        </svg>
        @if($cartCount > 0)
            <span class="cart-count" aria-hidden="true">{{ $cartCount }}</span>
        @endif
    </a>
</header>

<main>
    <div class="heading">
        <h1>OUR <span>COLLECTION</span></h1>
        <p>Semua koleksi Styles Squad, langsung dari katalog toko.</p>
    </div>

    @if(session('success'))
        <div class="notice success" role="status">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="notice errors" role="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form class="filters" method="GET" action="{{ route('produk') }}">
        <label class="sr-only" for="product-search">Cari produk</label>
        <input id="product-search" type="search" name="cari" value="{{ $search }}" placeholder="Cari nama, kode, merek, kategori">
        <label class="sr-only" for="product-category">Filter kategori</label>
        <select id="product-category" name="kategori">
            <option value="">Semua kategori</option>
            @foreach($categories as $availableCategory)
                <option value="{{ $availableCategory }}" @selected($category === $availableCategory)>{{ $availableCategory }}</option>
            @endforeach
        </select>
        <button type="submit">Cari</button>
        @if($search !== '' || $category !== '')
            <a class="filter-reset" href="{{ route('produk') }}">Reset</a>
        @endif
    </form>

    @forelse($products as $product)
        @if($loop->first)
            <div class="grid">
        @endif
        <article class="product">
            @if($product->photoUrl())
                <img class="photo" src="{{ $product->photoUrl() }}" alt="{{ $product->nama }}">
            @else
                <div class="photo" role="img" aria-label="Foto belum tersedia"></div>
            @endif
            <div class="info">
                <p class="category">{{ $product->kategori }}</p>
                <h2>{{ $product->nama }}</h2>
                <p class="product-meta">Kode: {{ $product->kode_produk }}</p>
                @if($product->merek)
                    <p class="product-meta">Merek: {{ $product->merek }}</p>
                @endif
                <p class="product-meta">Ukuran: {{ implode(', ', $product->availableSizes()) }}</p>
                @if($product->deskripsi)
                    <p class="product-description">{{ $product->deskripsi }}</p>
                @endif
                @if($product->availableColors() !== [])
                    <p class="product-meta">Warna: {{ implode(', ', $product->availableColors()) }}</p>
                @endif
                @if($product->isOnPromo())
                    <p class="price-original"><s>Rp{{ number_format($product->harga, 0, ',', '.') }}</s></p>
                    <p class="price">
                        Rp{{ number_format($product->hargaPromo(), 0, ',', '.') }}
                        <span class="discount-badge">{{ $product->promoAktif->nama }} Â· Diskon {{ $product->promoAktif->persentase_diskon }}%</span>
                    </p>
                @else
                    <p class="price">Rp{{ number_format($product->harga, 0, ',', '.') }}</p>
                @endif
                @if($product->stok > 0)
                    <p class="stock">Stok tersedia: {{ $product->stok }}</p>
                    <form class="product-actions" action="{{ route('keranjang.tambah') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="kembali_ke_produk" value="1">
                        <button type="submit" class="cart-icon-button" aria-label="Tambahkan {{ $product->nama }} ke keranjang" title="Tambahkan ke Keranjang">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                <path d="M16 6v6m-3-3h6"></path>
                            </svg>
                        </button>
                        <button type="submit" class="buy-now-button" name="beli_sekarang" value="1">Beli sekarang</button>
                    </form>
                @else
                    <p class="stock out-of-stock">Stok habis</p>
                    <button type="button" disabled style="opacity:.55;cursor:not-allowed;">Stok habis</button>
                @endif
            </div>
        </article>
        @if($loop->last)
            </div>
        @endif
    @empty
        <div class="empty">
            <h2>Produk tidak ditemukan</h2>
            <p>Coba ubah kata pencarian atau pilih kategori lain.</p>
        </div>
    @endforelse
</main>

<footer>Â© 2026 Styles Squad Â· Gaya Kamu, Cerita Kamu.</footer>
</body>
</html>
