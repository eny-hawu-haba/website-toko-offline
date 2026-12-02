@extends('admin')

@section('title', 'Tambah Produk')

@section('admin-content')
<style>
    .admin-product-create {
        color: #4c3b74;
    }

    .admin-product-create .container {
        max-width: 650px;
        margin: 0 auto;
    }

    .admin-product-create .header {
        background: #4c3b74;
        color: white;
        padding: 25px;
        border-radius: 12px 12px 0 0;
    }

    .admin-product-create .header h1 {
        margin: 0;
    }

    .admin-product-create .form-box {
        background: white;
        padding: 30px;
        border-radius: 0 0 12px 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .admin-product-create label {
        display: block;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .admin-product-create input,
    .admin-product-create select,
    .admin-product-create textarea {
        width: 100%;
        padding: 13px;
        margin-bottom: 20px;
        border: 1px solid #ddd;
        border-radius: 7px;
    }

    .admin-product-create input:focus,
    .admin-product-create select:focus,
    .admin-product-create textarea:focus {
        outline: none;
        border-color: #0369a1;
    }

    .admin-product-create textarea {
        min-height: 100px;
        resize: vertical;
    }

    .admin-product-create .btn {
        display: inline-block;
        padding: 12px 20px;
        border: none;
        border-radius: 7px;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
    }

    .admin-product-create .btn-simpan {
        background: #0369a1;
        color: white;
    }

    .admin-product-create .btn-kembali {
        background: #eee;
        color: #383344;
        margin-right: 10px;
    }

    .admin-product-create .btn-simpan:hover {
        background: #0369a1;
    }

    .admin-product-create .error {
        background: #ede7f6;
        color: #075985;
        padding: 15px;
        border-radius: 7px;
        margin-bottom: 20px;
    }

    .admin-product-create .footer {
        text-align: center;
        margin-top: 25px;
        color: #777;
    }
</style>

<div class="admin-product-create">
<div class="container">

    <div class="header">
        <h1>Tambah Produk</h1>
        <p>Styles Squad Admin Panel</p>
    </div>

    <div class="form-box">

        <a href="{{ route('admin.products.index') }}"
           class="btn btn-kembali">
            ← Kembali
        </a>

        <br><br>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.products.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <label for="kode_produk">Kode produk (opsional, otomatis jika kosong)</label>
            <input id="kode_produk" type="text" name="kode_produk"
                   placeholder="Contoh: SS-KA-001"
                   value="{{ old('kode_produk') }}" maxlength="50">

            <label>Nama Produk</label>
            <input type="text" name="nama"
                   placeholder="Contoh: Korean Knit Cardigan"
                   value="{{ old('nama') }}" required>

            <label>Kategori</label>
            <input type="text" name="kategori"
                   placeholder="Contoh: Wanita"
                   value="{{ old('kategori') }}" required>

            <label for="ukuran">Ukuran (pisahkan dengan koma)</label>
            <input id="ukuran" type="text" name="ukuran"
                   placeholder="Contoh: S, M, L, XL"
                   value="{{ old('ukuran') }}" maxlength="500">

            <label for="warna">Warna (pisahkan dengan koma)</label>
            <input id="warna" type="text" name="warna"
                   placeholder="Contoh: Hitam, Putih"
                   value="{{ old('warna') }}" maxlength="500">

            <label for="harga">Harga Jual (Rp)</label>
            <input type="number" name="harga"
                   placeholder="Contoh: 150000"
                   id="harga" value="{{ old('harga') }}" min="0" required>

            <label for="stok">Jumlah Stok</label>
            <input type="number" name="stok"
                   placeholder="Contoh: 20"
                   id="stok" value="{{ old('stok', 0) }}" min="0" required>

            <label for="stok_minimum">Stok Minimum</label>
            <input id="stok_minimum" type="number" name="stok_minimum"
                   value="{{ old('stok_minimum', 0) }}" min="0" required>

            <label for="status">Status Produk</label>
            <select id="status" name="status" required>
                <option value="active" @selected(old('status', 'active') === 'active')>Aktif</option>
                <option value="inactive" @selected(old('status') === 'inactive')>Tidak aktif</option>
            </select>

            <label for="foto">Foto Produk</label>
            <input id="foto" type="file" name="foto"
                   accept="image/jpeg,image/png,image/webp">

            <button type="submit" class="btn btn-simpan">
                + Simpan Produk
            </button>

        </form>

    </div>

</div>
</div>
@endsection
