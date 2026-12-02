
@extends('admin')

@section('title', 'Kelola Produk')

@section('admin-content')
<style>
        .admin-products * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .admin-products {
            font-family: Arial, sans-serif;
            background: #f8faff;
            color: #4c3b74;
        }

        .admin-products .container {
            width: 100%;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .btn {
            background: #0369a1;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #0369a1;
        }

        .success {
            background: #ede7f6;
            color: #4c3b74;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .form-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .product-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 12px;
            align-items: end;
        }

        .product-form label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: bold;
        }

        .product-form input, .product-form select, .product-form textarea,
        .product-filters input, .product-filters select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        .product-form textarea {
            min-height: 42px;
            resize: vertical;
        }

        .product-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .product-filters input {
            flex: 1 1 250px;
        }

        .product-filters .search-field {
            position: relative;
            flex: 1 1 250px;
        }

        .product-filters .search-field input {
            padding-right: 44px;
        }

        .product-filters .search-submit {
            position: absolute;
            top: 50%;
            right: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 0;
            background: transparent;
            color: #555;
            cursor: pointer;
            transform: translateY(-50%);
        }

        .product-filters .search-submit:hover {
            color: #0369a1;
        }

        .product-filters select {
            flex: 1 1 180px;
        }

        .product-filters .btn {
            font-size: 14px;
        }

        .table-wrap {
            overflow-x: auto;
            border-radius: 10px;
        }

        .errors {
            color: #075985;
            margin-bottom: 16px;
        }

        .admin-products table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        .admin-products th {
            background: #4c3b74;
            color: white;
            padding: 15px;
        }

        .admin-products td {
            padding: 13px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        .admin-products img {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 8px;
        }

        .edit {
            background: #0369a1;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 5px;
        }

        .hapus {
            background: #0369a1;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .aksi {
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        @media(max-width: 768px) {
            .admin-products .container {
                width: 95%;
            }

            .admin-products table {
                font-size: 12px;
            }

            .admin-products th, .admin-products td {
                padding: 8px;
            }
        }
</style>

<div class="admin-products">
<div class="container">

    <div class="top">
        <h2>Kelola Produk</h2>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="errors">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="form-card">
        <h3 style="margin-bottom:18px;">Tambah Produk</h3>
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="product-form">
            @csrf
            <div>
                <label for="kode_produk">Kode produk (opsional)</label>
                <input id="kode_produk" type="text" name="kode_produk" value="{{ old('kode_produk') }}" maxlength="50" placeholder="Otomatis jika kosong">
            </div>
            <div>
                <label for="nama">Nama produk</label>
                <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required>
            </div>
            <div>
                <label for="kategori">Kategori</label>
                <input id="kategori" type="text" name="kategori" value="{{ old('kategori') }}" required>
            </div>
            <div>
                <label for="ukuran">Ukuran</label>
                <input id="ukuran" type="text" name="ukuran" value="{{ old('ukuran') }}" placeholder="S, M, L, XL">
            </div>
            <div>
                <label for="warna">Warna</label>
                <input id="warna" type="text" name="warna" value="{{ old('warna') }}" placeholder="Hitam, Putih">
            </div>
            <div>
                <label for="harga">Harga jual (Rp)</label>
                <input id="harga" type="number" name="harga" min="0" value="{{ old('harga') }}" required>
            </div>
            <div>
                <label for="stok">Stok</label>
                <input id="stok" type="number" name="stok" min="0" value="{{ old('stok', 0) }}" required>
            </div>
            <div>
                <label for="stok_minimum">Stok minimum</label>
                <input id="stok_minimum" type="number" name="stok_minimum" min="0" value="{{ old('stok_minimum', 0) }}" required>
            </div>
            <div>
                <label for="status">Status produk</label>
                <select id="status" name="status" required>
                    <option value="active" @selected(old('status', 'active') === 'active')>Aktif</option>
                    <option value="inactive" @selected(old('status') === 'inactive')>Tidak aktif</option>
                </select>
            </div>
            <div>
                <label for="foto">Foto</label>
                <input id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp">
            </div>
            <button type="submit" class="btn">Simpan Produk</button>
        </form>
    </section>

    <form action="{{ route('admin.products.index') }}" method="GET" class="product-filters">
        <div class="search-field">
            <input type="search" name="cari" value="{{ $search }}" placeholder="Cari nama, kode, merek, kategori" aria-label="Cari produk">
            <button type="submit" class="search-submit" aria-label="Cari produk">
                <svg aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-4-4"></path>
                </svg>
            </button>
        </div>
        <select name="kategori" aria-label="Filter kategori">
            <option value="">Semua kategori</option>
            @foreach($categories as $availableCategory)
                <option value="{{ $availableCategory }}" @selected($category === $availableCategory)>{{ $availableCategory }}</option>
            @endforeach
        </select>
        @if($search !== '' || $category !== '')
            <a href="{{ route('admin.products.index') }}" class="btn">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Kode</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Merek</th>
                <th>Ukuran</th>
                <th>Warna</th>
                <th>Harga Modal</th>
                <th>Harga Jual</th>
                <th>Stok / Minimum</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        @if($product->photoUrl())
                            <img src="{{ $product->photoUrl() }}" alt="Foto Produk">
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $product->kode_produk }}</td>

                    <td>{{ $product->nama }}</td>

                    <td>{{ $product->kategori }}</td>

                    <td>{{ $product->merek ?: '-' }}</td>

                    <td>{{ implode(', ', $product->availableSizes()) }}</td>

                    <td>{{ implode(', ', $product->availableColors()) ?: '-' }}</td>

                    <td>{{ $product->harga_modal === null ? '-' : 'Rp '.number_format($product->harga_modal, 0, ',', '.') }}</td>

                    <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>

                    <td>
                        {{ $product->stok }} / {{ $product->stok_minimum }}
                        @if($product->isLowStock())
                            <br><small>Stok menipis</small>
                        @endif
                    </td>

                    <td>{{ $product->stockStatusLabel() }}</td>

                    <td>
                        <div class="aksi">

                            <a href="{{ route('admin.products.edit', $product->id) }}" class="edit">
                                Edit
                            </a>

                            <form action="{{ route('admin.products.destroy', $product->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="hapus">
                                    Hapus
                                </button>

                            </form>

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="13">
                        Belum ada produk. Silakan tambah produk terlebih dahulu.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

</div>

</div>
@endsection
