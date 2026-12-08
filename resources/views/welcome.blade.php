<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>{{ $settings->store_name }} | Fashion Store</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', Arial, sans-serif;
        }

        body {
            background: #f8faff;
            color: #2f2c38;
        }

        .flash-message {
            padding: 14px 6%;
            background: #ede7f6;
            color: #4c3b74;
            font-weight: 600;
        }

        /* HEADER */
        .header {
            height: 75px;
            background: #4c3b74;
            color: white;
            display: flex;
            align-items: center;
            padding: 0 6%;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .menu-button {
            background: none;
            border: none;
            color: white;
            font-size: 30px;
            cursor: pointer;
            width: 45px;
        }

        .logo {
            margin-left: 20px;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        /* SIDEBAR */
        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.6);
            z-index: 200;
            display: none;
        }

        .overlay.active {
            display: block;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: -320px;
            width: 300px;
            height: 100%;
            background: white;
            z-index: 300;
            padding: 25px;
            transition: .3s ease;
            overflow-y: auto;
        }

        .sidebar.active {
            left: 0;
        }

        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #eee;
        }

        .sidebar-header h2 {
            color: #0369a1;
            font-size: 21px;
        }

        .close-button {
            border: none;
            background: none;
            font-size: 29px;
            cursor: pointer;
        }

        .menu-title {
            margin: 25px 0 12px;
            color: #999;
            font-size: 12px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            padding: 13px;
            color: #383344;
            text-decoration: none;
            border-radius: 9px;
            margin-bottom: 5px;
            transition: .2s;
        }

        .sidebar a:hover {
            background: #ede7f6;
            color: #0369a1;
        }

        /* HERO */
        .welcome {
            padding: 95px 8%;
            background: linear-gradient(120deg, #ede7f6, #fff);
            min-height: 390px;
            display: flex;
            align-items: center;
        }

        .welcome-content {
            max-width: 750px;
        }

        .welcome small {
            color: #0369a1;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .welcome h1 {
            font-size: 48px;
            margin: 20px 0;
            line-height: 1.2;
        }

        .welcome h1 span {
            color: #0369a1;
        }

        .welcome p {
            color: #666;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 28px;
        }

        .btn-primary {
            display: inline-block;
            background: #0369a1;
            color: white;
            padding: 13px 27px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn-primary:hover {
            background: #4c3b74;
            transform: translateY(-3px);
        }

        /* PRODUK */
        .products {
            padding: 70px 7%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-heading h2 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .section-heading p {
            color: #888;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 25px rgba(3,105,161,.13);
        }

        .product-card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            display: block;
        }

        .product-info {
            padding: 20px;
        }

        .product-info h3 {
            font-size: 17px;
            margin-bottom: 10px;
        }

        .price {
            color: #0369a1;
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .product-button {
            display: block;
            text-align: center;
            background: #4c3b74;
            color: white;
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            transition: .3s;
        }

        .product-button:hover {
            background: #0369a1;
        }

        .footer {
            scroll-margin-top: 90px;
        }

        /* FOOTER */
        .footer {
            background: white;
            padding: 55px 6%;
        }

        .footer-container {
            display: grid;
            grid-template-columns: 2fr .8fr .8fr 1fr;
            gap: 40px;
        }

        .footer h3 {
            font-size: 15px;
            margin-bottom: 16px;
        }

        .footer p {
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 12px;
            color: #555;
        }

        .footer a {
            display: block;
            text-decoration: none;
            color: #555;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .footer a:hover {
            color: #0369a1;
        }

        .footer-brand {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .footer-bottom {
            border-top: 1px solid #eee;
            padding: 20px;
            text-align: center;
            background: white;
            color: #777;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .header {
                padding: 0 18px;
            }

            .logo {
                font-size: 19px;
                margin-left: 10px;
            }

            .welcome {
                padding: 65px 7%;
            }

            .welcome h1 {
                font-size: 34px;
            }

            .product-grid,
            .footer-container {
                grid-template-columns: 1fr;
            }

            .product-card img {
                height: 300px;
            }

            .promo {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>

    @if(session('success'))
        <div class="flash-message" role="status">{{ session('success') }}</div>
    @endif

    <!-- HEADER -->
    <header class="header">

        <button class="menu-button" onclick="openMenu()" aria-label="Buka menu">
            â˜°
        </button>

        <div class="logo">
            {{ $settings->store_name }}
        </div>

    </header>

    <!-- OVERLAY -->
    <div class="overlay" id="overlay" onclick="closeMenu()"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="sidebar-header">
            <h2>{{ $settings->store_name }}</h2>
            <button class="close-button" onclick="closeMenu()">Ã—</button>
        </div>

        <p class="menu-title">MENU UTAMA</p>

        <a href="{{ route('home') }}">âŒ‚ Beranda</a>
        <a href="{{ route('produk') }}">â™§ Produk</a>
        <a href="{{ route('promo') }}">âœ¦ Promo</a>
        <a href="{{ route('keranjang') }}" onclick="closeMenu()"><span aria-hidden="true">ðŸ›’</span> Keranjang</a>

        <p class="menu-title">AKUN</p>

        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">â™™ {{ auth()->user()->name }} Â· Dashboard Admin</a>
            @elseif(auth()->user()->role === 'cashier')
                <a href="{{ route('kasir.dashboard') }}">â™™ {{ auth()->user()->name }} Â· Dashboard Kasir</a>
            @else
                <a href="{{ route('customer.dashboard') }}">â™™ {{ auth()->user()->name }} Â· Profil Saya</a>
            @endif
        @else
            <a href="{{ route('register') }}">ï¼‹ Daftar Akun</a>
        @endauth

            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.settings.edit') }}">âš™ Pengaturan Website</a>
                @endif
            @endauth

        <p class="menu-title">INFORMASI TOKO</p>

        <a href="{{ route('about') }}" onclick="closeMenu()">â—ˆ Tentang Kami</a>
        <a href="{{ route('contact') }}" onclick="closeMenu()">â˜Ž Kontak Kami</a>

    </aside>

    <!-- HERO -->
    <section class="welcome">

        <div class="welcome-content">

            <small>{{ $settings->hero_eyebrow }}</small>

            <h1>
                {{ $settings->hero_title }}
                <span>{{ $settings->hero_highlight }}</span>
            </h1>

            <p>
                {{ $settings->hero_description }}
            </p>

            <a href="{{ route('produk') }}" class="btn-primary">
                Lihat Koleksi Produk â†’
            </a>

        </div>

    </section>

    <!-- PRODUK -->
    <section class="products">

        <div class="section-heading">
            <h2>Koleksi Fashion</h2>
            <p>Temukan pilihan fashion favoritmu di Styles Squad.</p>
        </div>

        <div class="product-grid">

            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=700" alt="Basic T-Shirt">
                <div class="product-info">
                    <h3>Basic T-Shirt</h3>
                    <p class="price">Rp75.000</p>
                    <a href="{{ route('produk') }}" class="product-button">Lihat Produk</a>
                </div>
            </div>

            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=700" alt="Premium Hoodie">
                <div class="product-info">
                    <h3>Premium Hoodie</h3>
                    <p class="price">Rp150.000</p>
                    <a href="{{ route('produk') }}" class="product-button">Lihat Produk</a>
                </div>
            </div>

            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=700" alt="Casual Jeans">
                <div class="product-info">
                    <h3>Casual Jeans</h3>
                    <p class="price">Rp180.000</p>
                    <a href="{{ route('produk') }}" class="product-button">Lihat Produk</a>
                </div>
            </div>

            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=700" alt="Streetwear">
                <div class="product-info">
                    <h3>Streetwear</h3>
                    <p class="price">Rp120.000</p>
                    <a href="{{ route('produk') }}" class="product-button">Lihat Produk</a>
                </div>
            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="footer" id="kontak">

        <div class="footer-container">

            <div>
                <div class="footer-brand">{{ $settings->store_name }}</div>
                <p>{{ $settings->tagline }}</p>
                <p>Discover Your World of Styles.</p>
                <p>
                    <strong>Alamat:</strong><br>
                    {{ $settings->address }}
                </p>
                <p>
                    <strong>Jam Operasional:</strong><br>
                    {{ $settings->operating_hours }}
                </p>
            </div>

            <div>
                <h3>INFO</h3>
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('produk') }}">Produk</a>
                <a href="{{ route('promo') }}">Promo</a>
                <a href="{{ route('keranjang') }}">Keranjang</a>
                <a href="{{ route('about') }}">Tentang Kami</a>
            </div>

            <div>
                <h3>BANTUAN</h3>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                    @elseif(auth()->user()->role === 'cashier')
                        <a href="{{ route('kasir.dashboard') }}">Dashboard Kasir</a>
                    @else
                        <a href="{{ route('customer.dashboard') }}">Profil Saya</a>
                    @endif
                @else
                    <a href="{{ route('register') }}">Daftar Akun</a>
                @endauth
                <a href="{{ route('produk') }}">Belanja</a>
            </div>

            <div>
                <h3>KONTAK</h3>
                <a href="{{ route('contact') }}">Kontak Kami</a>
                <p>Email:</p>
                <a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>
                <p>Nomor Handphone:</p>
                <a href="tel:{{ $settings->phone }}">{{ $settings->phone }}</a>
                <p>Hubungi kami untuk informasi produk dan pemesanan.</p>
            </div>

        </div>

    </footer>

    <!-- COPYRIGHT -->
    <div class="footer-bottom">
        Â© 2026 Styles Squad. All Rights Reserved.
        <br>
        Gaya Kamu, Cerita Kamu.
    </div>

    <!-- JAVASCRIPT -->
    <script>
        function openMenu() {
            document.getElementById('sidebar').classList.add('active');
            document.getElementById('overlay').classList.add('active');
        }

        function closeMenu() {
            document.getElementById('sidebar').classList.remove('active');
            document.getElementById('overlay').classList.remove('active');
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeMenu();
            }
        });
    </script>

</body>
</html>
