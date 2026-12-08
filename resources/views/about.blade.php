<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Tentang Kami | {{ $settings->store_name }}</title>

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

        .cart {
            margin-left: auto;
            padding: 10px 15px;
            border-radius: 8px;
            background: #0369a1;
            font-size: 14px;
            font-weight: 700;
        }

        main {
            display: grid;
            flex: 1;
            place-items: center;
            padding: 48px 6%;
        }

        .about-card {
            width: min(900px, 100%);
            padding: clamp(36px, 8vw, 82px);
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 18px 45px #4c3b741f;
            text-align: center;
        }

        h1 {
            margin: 0 0 20px;
            color: #0369a1;
            font-size: clamp(30px, 5vw, 48px);
            line-height: 1.15;
        }

        p {
            max-width: 650px;
            margin: 0 auto 16px;
            color: #666;
            font-size: 16px;
            line-height: 1.8;
        }

        h2 {
            margin: 34px 0 16px;
            color: #383344;
            font-size: 20px;
        }

        .about-features {
            display: grid;
            max-width: 760px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin: 0 auto;
            text-align: left;
        }

        .about-feature {
            display: block;
            padding: 16px;
            border: 1px solid #e0f2fe;
            border-radius: 12px;
            background: #f8faff;
            color: #0369a1;
            text-decoration: none;
            transition: border-color .2s ease, transform .2s ease;
        }

        .about-feature:hover,
        .about-feature:focus-visible {
            transform: translateY(-2px);
            border-color: #0369a1;
        }

        .about-feature strong {
            display: block;
            margin-bottom: 6px;
        }

        .about-feature span {
            color: #666;
            font-size: 13px;
            line-height: 1.5;
        }

        .home-link {
            display: inline-block;
            margin-top: 16px;
            padding: 13px 22px;
            border-radius: 28px;
            background: #0369a1;
            color: #fff;
            font-weight: 700;
            text-decoration: none;
        }

        @media (max-width: 520px) {
            header {
                padding: 12px 5%;
            }

            .brand {
                font-size: 16px;
            }

            .cart {
                padding: 9px 11px;
                font-size: 12px;
            }

            main {
                padding: 32px 5%;
            }

            .about-features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<header>
    <a class="back" href="{{ route('home') }}" aria-label="Kembali ke beranda">â†</a>
    <a class="brand" href="{{ route('home') }}">{{ $settings->store_name }}</a>
    <a class="cart" href="{{ route('keranjang') }}">Keranjang</a>
</header>

<main>
    <section class="about-card" aria-labelledby="about-heading">
        <h1 id="about-heading">Tentang Kami</h1>
        <p>{{ $settings->store_name }} adalah toko fashion online yang menyediakan pilihan pakaian untuk melengkapi gaya sehari-hari.</p>
        <p>Melalui website ini, kamu dapat menjelajahi katalog, melihat informasi produk, menambahkan pilihan ke keranjang, dan menemukan promo toko.</p>
        <p>{{ $settings->tagline }}</p>

        <h2>Informasi dan Fitur Website</h2>
        <div class="about-features">
            <a class="about-feature" href="{{ route('produk') }}">
                <strong>Koleksi Produk</strong>
                <span>Jelajahi katalog dan informasi produk fashion.</span>
            </a>
            <a class="about-feature" href="{{ route('promo') }}">
                <strong>Promo</strong>
                <span>Lihat informasi promo yang tersedia.</span>
            </a>
            <a class="about-feature" href="{{ route('keranjang') }}">
                <strong>Keranjang</strong>
                <span>Periksa produk pilihan dan lanjutkan pembelian.</span>
            </a>
            <a class="about-feature" href="{{ route('contact') }}">
                <strong>Kontak Kami</strong>
                <span>Lihat email, nomor telepon, alamat, dan jam operasional.</span>
            </a>
        </div>

        <a class="home-link" href="{{ route('home') }}">Kembali ke Beranda</a>
    </section>
</main>
</body>
</html>
