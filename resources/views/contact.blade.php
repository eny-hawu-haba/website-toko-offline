<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Kontak Kami | {{ $settings->store_name }}</title>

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

        .contact-card {
            width: min(900px, 100%);
            padding: clamp(30px, 7vw, 64px);
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 18px 45px #4c3b741f;
        }

        h1 {
            margin: 0 0 12px;
            color: #0369a1;
            font-size: clamp(30px, 5vw, 48px);
            text-align: center;
        }

        .intro {
            margin: 0 auto 30px;
            color: #666;
            line-height: 1.8;
            text-align: center;
        }

        .contact-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .contact-item {
            padding: 18px;
            border-radius: 12px;
            background: #f8faff;
            color: #444;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .contact-item strong {
            display: block;
            margin-bottom: 5px;
            color: #0369a1;
        }

        .contact-item a {
            color: #0369a1;
            text-decoration: none;
        }

        .contact-item a:hover,
        .contact-item a:focus-visible {
            text-decoration: underline;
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

            .contact-list {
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
    <section class="contact-card" aria-labelledby="contact-heading">
        <h1 id="contact-heading">Kontak Kami</h1>
        <p class="intro">Hubungi kami untuk informasi produk dan pemesanan.</p>

        <div class="contact-list">
            <div class="contact-item">
                <strong>Email:</strong>
                <a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>
            </div>
            <div class="contact-item">
                <strong>Nomor Handphone:</strong>
                <a href="tel:{{ $settings->phone }}">{{ $settings->phone }}</a>
            </div>
            <div class="contact-item">
                <strong>Alamat:</strong>
                {{ $settings->address }}
            </div>
            <div class="contact-item">
                <strong>Jam Operasional:</strong>
                {{ $settings->operating_hours }}
            </div>
        </div>
    </section>
</main>
</body>
</html>
