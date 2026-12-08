<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <title>Stok Produk - Styles Squad</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f8faff; color: #2f2c38; font-family: Arial, sans-serif; }
        h1 { margin: 0 0 7px; }
        .subtitle { margin: 0 0 20px; color: #676174; }
        .filters { display: grid; grid-template-columns: minmax(220px, 1fr) auto; gap: 12px; margin-bottom: 16px; padding: 16px; border: 1px solid #e0f2fe; border-radius: 12px; background: #fff; }
        .search-row { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 8px; }
        .filters input, .filters select { min-height: 42px; padding: 9px 11px; border: 1px solid #dbeafe; border-radius: 7px; background: #fff; color: #2f2c38; font: inherit; }
        .filter-button, .quick-filter { display: inline-flex; align-items: center; justify-content: center; min-height: 42px; padding: 9px 12px; border: 0; border-radius: 7px; background: #0369a1; color: #fff; font-weight: 700; text-decoration: none; }
        .quick-filters { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
        .quick-filter { min-height: 36px; border: 1px solid #dbeafe; background: #fff; color: #0369a1; }
        .quick-filter.active { border-color: #0369a1; background: #0369a1; color: #fff; }
        .stock-panel { overflow: hidden; border: 1px solid #e0f2fe; border-radius: 12px; background: #fff; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 13px 12px; border-bottom: 1px solid #e0f2fe; text-align: left; vertical-align: middle; }
        th { background: #f8faff; color: #676174; font-size: 12px; }
        td { font-size: 14px; }
        .product-name { display: block; font-weight: 800; }
        .muted { display: block; margin-top: 4px; color: #676174; font-size: 12px; }
        .stock-value { font-size: 16px; font-weight: 800; }
        .badge { display: inline-block; padding: 5px 9px; border-radius: 999px; background: #dcfce7; color: #166534; font-size: 12px; font-weight: 800; }
        .badge.low { background: #fef3c7; color: #92400e; }
        .badge.out { background: #fee2e2; color: #991b1b; }
        .badge.inactive { background: #e5e7eb; color: #4b5563; }
        .empty { padding: 25px; color: #676174; text-align: center; }
        .pagination { padding: 14px 16px; }
        @media (max-width: 700px) {
            .filters { grid-template-columns: 1fr; }
            .search-row { grid-template-columns: 1fr; }
            .filter-button { width: 100%; }
            table { min-width: 650px; }
        }
    </style>
</head>
<body class="kasir-app-with-sidebar">
@include('partials.kasir-sidebar')

<main class="kasir-page-main">
    <h1>Stok Produk</h1>
    <p class="subtitle">Pantau ketersediaan barang, stok minimum, dan produk yang habis.</p>

    <form class="filters" method="GET" action="{{ route('kasir.stock.index') }}">
        <div class="search-row">
            <input type="search" name="cari" value="{{ $search }}" placeholder="Cari nama, merek, atau kode produk">
            <button class="filter-button" type="submit">Cari</button>
        </div>
        <select name="filter" aria-label="Filter stok" onchange="this.form.submit()">
            <option value="all" @selected($filter === 'all')>Semua stok</option>
            <option value="available" @selected($filter === 'available')>Tersedia</option>
            <option value="low" @selected($filter === 'low')>Stok minimum</option>
            <option value="out" @selected($filter === 'out')>Stok habis</option>
        </select>
    </form>

    <div class="quick-filters" aria-label="Filter cepat stok">
        <a class="quick-filter {{ $filter === 'all' ? 'active' : '' }}" href="{{ route('kasir.stock.index', ['cari' => $search, 'filter' => 'all']) }}">Semua</a>
        <a class="quick-filter {{ $filter === 'available' ? 'active' : '' }}" href="{{ route('kasir.stock.index', ['cari' => $search, 'filter' => 'available']) }}">Tersedia</a>
        <a class="quick-filter {{ $filter === 'low' ? 'active' : '' }}" href="{{ route('kasir.stock.index', ['cari' => $search, 'filter' => 'low']) }}">Stok Minimum</a>
        <a class="quick-filter {{ $filter === 'out' ? 'active' : '' }}" href="{{ route('kasir.stock.index', ['cari' => $search, 'filter' => 'out']) }}">Stok Habis</a>
    </div>

    <section class="stock-panel" aria-label="Daftar stok produk">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <span class="product-name">{{ $product->nama }}</span>
                                <span class="muted">{{ $product->kode_produk }} Â· {{ $product->merek ?: '-' }}</span>
                            </td>
                            <td>{{ $product->kategori }}</td>
                            <td>Rp{{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="stock-value">{{ $product->stok }}</span>
                                <span class="muted">Minimum {{ $product->stok_minimum }}</span>
                            </td>
                            <td>
                                @if(! $product->isActive())
                                    <span class="badge inactive">Tidak aktif</span>
                                @elseif($product->stok === 0)
                                    <span class="badge out">Habis</span>
                                @elseif($product->isLowStock())
                                    <span class="badge low">Stok minimum</span>
                                @else
                                    <span class="badge">Tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><div class="empty">Tidak ada produk yang cocok dengan filter.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $products->links('vendor.pagination.kasir') }}</div>
    </section>
</main>
</body>
</html>
