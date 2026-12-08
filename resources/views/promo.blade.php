<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Promo | {{ $settings->store_name }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            margin: 0;
            background: #f8faff;
            color: #2f2c38;
            font-family: Arial, sans-serif;
        }

        header {
            display: flex;
            min-height: 74px;
            align-items: center;
            gap: 18px;
            padding: 12px 6%;
            background: #4c3b74;
            color: #fff;
        }

        header a {
            color: #fff;
            text-decoration: none;
        }

        .back {
            font-size: 24px;
        }

        .brand {
            font-size: 20px;
            font-weight: 800;
        }

        main {
            display: flex;
            flex: 1;
            flex-direction: column;
            align-items: center;
            gap: 40px;
            padding: 48px 6%;
        }

        .promo-card {
            width: min(900px, 100%);
            padding: clamp(36px, 8vw, 82px);
            border-radius: 22px;
            background: linear-gradient(135deg, #4c3b74, #0369a1);
            box-shadow: 0 18px 45px #4c3b741f;
            color: #fff;
            text-align: center;
        }

        .promo-products {
            width: min(1100px, 100%);
        }

        .promo-products h2 {
            margin: 0 0 20px;
            color: #4c3b74;
            text-align: center;
        }

        .promo-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .promo-product {
            overflow: hidden;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 6px 22px #0000000c;
        }

        .promo-photo {
            display: block;
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: #ede7f6;
        }

        .promo-product-info {
            padding: 18px;
        }

        .discount-badge {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 999px;
            background: #ede7f6;
            color: #4c3b74;
            font-size: 12px;
            font-weight: 700;
        }

        .promo-product h3 {
            margin: 12px 0;
            color: #2f2c38;
            font-size: 18px;
        }

        .original-price {
            margin: 0 0 4px;
            color: #777;
            font-size: 14px;
        }

        .promo-price {
            margin: 0 0 16px;
            color: #0369a1;
            font-size: 19px;
            font-weight: 700;
        }

        .product-link {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 8px;
            background: #4c3b74;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .empty-promos {
            padding: 28px;
            border-radius: 14px;
            background: #fff;
            color: #777;
            text-align: center;
        }

        .promo-label {
            display: inline-block;
            margin-bottom: 18px;
            padding: 8px 13px;
            border: 1px solid #ffffff50;
            border-radius: 24px;
            color: #ede7f6;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0 0 16px;
            font-size: clamp(30px, 5vw, 48px);
            line-height: 1.15;
        }

        .description {
            max-width: 650px;
            margin: 0 auto 28px;
            color: #c4b5fd;
            font-size: 16px;
            line-height: 1.8;
        }

        .shop-link {
            display: inline-block;
            padding: 13px 22px;
            border-radius: 28px;
            background: #fff;
            color: #0369a1;
            font-weight: 700;
            text-decoration: none;
            transition: transform .2s ease, background .2s ease;
        }

        .shop-link:hover,
        .shop-link:focus-visible {
            transform: translateY(-2px);
            background: #ede7f6;
        }

        footer {
            padding: 18px;
            color: #777;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 520px) {
            header {
                padding: 12px 5%;
            }

            .brand {
                font-size: 16px;
            }

            main {
                padding: 32px 5%;
            }

            .promo-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<header>
    <a class="back" href="{{ route('home') }}" aria-label="Kembali ke beranda">â†</a>
    <a class="brand" href="{{ route('home') }}">{{ $settings->store_name }}</a>
</header>

<main>
    <section class="promo-card" aria-labelledby="promo-heading">
        <span class="promo-label">Promo Spesial</span>
        <h1 id="promo-heading">{{ $settings->promo_title }}</h1>
        <p class="description">{{ $settings->promo_description }}</p>
        <a class="shop-link" href="{{ route('produk') }}">Lihat Koleksi Produk</a>
    </section>

    <section class="promo-products" aria-labelledby="promo-products-heading">
        <h2 id="promo-products-heading">Produk dengan Promo</h2>
        @if($promoProducts->isNotEmpty())
            <div class="promo-grid">
                @foreach($promoProducts as $product)
                    @php
                        $promo = $product->promo;
                        $isScheduled = $promo->mulai_pada->isFuture();
                    @endphp
                    <article class="promo-product">
                        @if($product->photoUrl())
                            <img class="promo-photo" src="{{ $product->photoUrl() }}" alt="{{ $product->nama }}">
                        @else
                            <div class="promo-photo" role="img" aria-label="Foto belum tersedia"></div>
                        @endif
                        <div class="promo-product-info">
                            <span class="discount-badge">{{ $promo->nama }} Â· Diskon {{ $promo->persentase_diskon }}%</span>
                            @if($isScheduled)
                                <span class="discount-badge">Terjadwal</span>
                            @endif
                            <h3>{{ $product->nama }}</h3>
                            <p class="original-price"><s>Rp{{ number_format($product->harga, 0, ',', '.') }}</s></p>
                            <p class="promo-price">Rp{{ number_format($promo->hargaSetelahDiskon((float) $product->harga), 0, ',', '.') }}</p>
                            @if($isScheduled)
                                <p class="original-price">Mulai {{ $promo->mulai_pada->format('d/m/Y H:i') }}</p>
                            @endif
                            <a class="product-link" href="{{ route('produk', ['cari' => $product->nama]) }}">Lihat Produk</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <p class="empty-promos">Belum ada produk dengan promo saat ini.</p>
        @endif
    </section>
</main>

<footer>Â© 2026 {{ $settings->store_name }}</footer>
</body>
</html>
