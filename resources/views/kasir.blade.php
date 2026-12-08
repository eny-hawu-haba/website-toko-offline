
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
<title>Kasir - Styles Squad</title>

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

header {
    background: #4c3b74;
    color: white;
    padding: 20px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    color: #c4b5fd;
    font-size: 24px;
    font-weight: bold;
}

nav a {
    color: white;
    text-decoration: none;
    margin-left: 20px;
}

.container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
}

h1 {
    color: #2f2c38;
    margin-bottom: 25px;
}

.checkout-layout {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 25px;
}

.box {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 4px 15px #00000010;
}

.box h2 {
    margin-bottom: 20px;
    color: #2f2c38;
}

.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

input, textarea, select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
}

textarea {
    resize: vertical;
    min-height: 90px;
}

.product {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
}

.product-name {
    font-weight: bold;
}

.product-price {
    color: #0369a1;
}

.total {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #ddd;
    font-size: 20px;
    font-weight: bold;
}

.btn {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 8px;
    background: #0369a1;
    color: white;
    font-size: 16px;
    cursor: pointer;
    margin-top: 20px;
}

.btn:hover {
    background: #075985;
}

.back {
    display: inline-block;
    margin-top: 20px;
    color: #0369a1;
    text-decoration: none;
}

@media(max-width: 768px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }

    header {
        flex-direction: column;
        gap: 15px;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">STYLES SQUAD</div>

    <nav>
        <a href="/">Home</a>
        <a href="/produk">Produk</a>
        <a href="/keranjang">Keranjang</a>
    </nav>
</header>

<div class="container">

    <h1>Checkout & Pembayaran ðŸ›ï¸</h1>

    <div class="checkout-layout">

        <!-- FORM PELANGGAN -->
        <div class="box">
            <h2>Data Pelanggan</h2>

            <form id="checkoutForm">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" id="nama" required
                    placeholder="Masukkan nama lengkap">
                </div>

                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="tel" id="hp" required
                    placeholder="08xxxxxxxxxx">
                </div>

                <div class="form-group">
                    <label>Alamat Pengiriman</label>
                    <textarea id="alamat" required
                    placeholder="Masukkan alamat lengkap"></textarea>
                </div>

                <div class="form-group">
                    <label>Metode Pembayaran</label>
                    <select id="pembayaran" required>
                        <option value="">-- Pilih Pembayaran --</option>
                        <option value="COD">COD (Bayar di Tempat)</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="E-Wallet">E-Wallet</option>
                    </select>
                </div>

                <button type="submit" class="btn">
                    Buat Pesanan
                </button>

            </form>

            <a href="/keranjang" class="back">
                â† Kembali ke Keranjang
            </a>
        </div>

        <!-- RINGKASAN PESANAN -->
        <div class="box">
            <h2>Ringkasan Pesanan</h2>

            <div id="produk-list"></div>

            <div class="total">
                <span>Total</span>
                <span id="total">Rp0</span>
            </div>
        </div>

    </div>
</div>

<script>

function getCart() {
    return JSON.parse(localStorage.getItem('cart')) || [];
}

function rupiah(angka) {
    return 'Rp' + Number(angka).toLocaleString('id-ID');
}

function tampilkanPesanan() {

    const cart = getCart();
    const list = document.getElementById('produk-list');

    if (cart.length === 0) {

        list.innerHTML = `
            <p>Keranjang masih kosong.</p>
            <a href="/produk" class="back">Belanja Produk</a>
        `;

        document.getElementById('total').textContent = 'Rp0';
        document.getElementById('checkoutForm').querySelector('button').disabled = true;

        return;
    }

    let total = 0;

    list.innerHTML = cart.map(item => {

        const harga = Number(item.harga) || 0;
        const jumlah = Number(item.jumlah) || 1;
        const subtotal = harga * jumlah;

        total += subtotal;

        return `
            <div class="product">
                <div>
                    <div class="product-name">${item.nama}</div>
                    <small>${jumlah} x ${rupiah(harga)}</small>
                </div>

                <div class="product-price">
                    ${rupiah(subtotal)}
                </div>
            </div>
        `;

    }).join('');

    document.getElementById('total').textContent = rupiah(total);
}

document.getElementById('checkoutForm').addEventListener('submit', function(e) {

    e.preventDefault();

    const cart = getCart();

    if (cart.length === 0) {
        alert('Keranjang masih kosong!');
        return;
    }

    let total = 0;

    cart.forEach(item => {
        total += Number(item.harga) * Number(item.jumlah || 1);
    });

    const sekarang = new Date();

    const transaksi = {

        nomor: 'SS-' + Date.now(),

        tanggal: sekarang.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        }),

        jam: sekarang.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        }),

        nama: document.getElementById('nama').value,
        hp: document.getElementById('hp').value,
        alamat: document.getElementById('alamat').value,
        pembayaran: document.getElementById('pembayaran').value,

        produk: cart,
        total: total
    };

    localStorage.setItem('transaksi', JSON.stringify(transaksi));

    localStorage.removeItem('cart');

    window.location.href = '/struk';

});

tampilkanPesanan();

</script>

</body>
</html>
