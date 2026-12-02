@extends('admin')

@section('title', 'Edit Produk')

@section('admin-content')
<style>
    .admin-product-edit {
        color: #4c3b74;
    }

    .admin-product-edit .container {
        width: 90%;
        max-width: 800px;
        margin: 0 auto;
        background: white;
        padding: 30px;
        border-radius: 12px;
    }

    .admin-product-edit h2 {
        margin-top: 0;
    }

    .admin-product-edit label {
        display: block;
        margin-top: 18px;
        margin-bottom: 8px;
        font-weight: bold;
    }

    .admin-product-edit input,
    .admin-product-edit select,
    .admin-product-edit textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 7px;
    }

    .admin-product-edit textarea {
        min-height: 110px;
        resize: vertical;
    }

    .admin-product-edit button,
    .admin-product-edit .back {
        display: inline-block;
        margin-top: 25px;
        padding: 12px 20px;
        border: none;
        border-radius: 7px;
        background: #0369a1;
        color: white;
        text-decoration: none;
        cursor: pointer;
    }

    .admin-product-edit .back {
        background: #555;
        margin-left: 10px;
    }

    .admin-product-edit img {
        width: 100px;
        margin-top: 10px;
        border-radius: 8px;
    }
</style>

<div class="admin-product-edit">
<div class="container">

    <h2>Edit Produk</h2>

    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label for="kode_produk">Kode Produk</label>
        <input id="kode_produk" type="text" name="kode_produk" value="{{ old('kode_produk', $product->kode_produk) }}" maxlength="50" required>

        <label for="nama">Nama Produk</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama', $product->nama) }}" required>

        <label for="kategori">Kategori</label>
        <input id="kategori" type="text" name="kategori" value="{{ old('kategori', $product->kategori) }}" required>

        <label for="ukuran">Ukuran (pisahkan dengan koma)</label>
        <input id="ukuran" type="text" name="ukuran" value="{{ old('ukuran', $product->ukuran) }}" maxlength="500">

        <label for="warna">Warna (pisahkan dengan koma)</label>
        <input id="warna" type="text" name="warna" value="{{ old('warna', $product->warna) }}" maxlength="500">

        <label for="harga">Harga Jual (Rp)</label>
        <input id="harga" type="number" name="harga" value="{{ old('harga', $product->harga) }}" min="0" required>

        <label for="stok">Stok</label>
        <input id="stok" type="number" name="stok" value="{{ old('stok', $product->stok) }}" min="0" required>

        <label for="stok_minimum">Stok Minimum</label>
        <input id="stok_minimum" type="number" name="stok_minimum" value="{{ old('stok_minimum', $product->stok_minimum) }}" min="0" required>

        <label for="status">Status Produk</label>
        <select id="status" name="status" required>
            <option value="active" @selected(old('status', $product->status) === 'active')>Aktif</option>
            <option value="inactive" @selected(old('status', $product->status) === 'inactive')>Tidak aktif</option>
        </select>

        <label for="foto">Foto Produk</label>
        @if($product->photoUrl())
            <img src="{{ $product->photoUrl() }}" alt="Foto Produk">
        @endif

        <input id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp">

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ route('admin.products.index') }}" class="back">
            Kembali
        </a>

    </form>

</div>
</div>
@endsection
