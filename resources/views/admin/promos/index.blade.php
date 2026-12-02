@extends('admin')

@section('title', 'Kelola Promo')

@section('admin-content')
<style>
    .admin-promos {
        color: #2f2c38;
    }

    .promos-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }

    .promos-heading h2 {
        margin: 0;
        color: #4c3b74;
    }

    .promo-button {
        display: inline-block;
        padding: 11px 16px;
        border: 0;
        border-radius: 8px;
        background: #0369a1;
        color: #fff;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .promo-notice,
    .promo-empty {
        margin-bottom: 18px;
        padding: 15px;
        border-radius: 9px;
        background: #fff;
        color: #6b6576;
    }

    .promo-notice {
        background: #ede7f6;
        color: #4c3b74;
    }

    .promo-table-wrap {
        overflow-x: auto;
        border-radius: 10px;
    }

    .promo-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
    }

    .promo-table th {
        padding: 13px;
        background: #4c3b74;
        color: #fff;
        text-align: left;
        white-space: nowrap;
    }

    .promo-table td {
        padding: 13px;
        border-bottom: 1px solid #eee;
        vertical-align: top;
    }

    .promo-muted {
        display: block;
        margin-top: 5px;
        color: #777;
        font-size: 12px;
    }

    .promo-status {
        display: inline-block;
        padding: 5px 8px;
        border-radius: 999px;
        background: #ede7f6;
        color: #4c3b74;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .promo-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .promo-delete {
        padding: 9px 11px;
        border: 0;
        border-radius: 7px;
        background: #f3f4f6;
        color: #4b5563;
        font-weight: 700;
        cursor: pointer;
    }

    @media (max-width: 640px) {
        .promos-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<section class="admin-promos">
    <div class="promos-heading">
        <div>
            <h2>Kelola Promo</h2>
            <p class="subtitle">Atur diskon produk beserta masa berlakunya.</p>
        </div>
        <a class="promo-button" href="{{ route('admin.promos.create') }}">+ Buat Promo</a>
    </div>

    @if(session('success'))
        <div class="promo-notice" role="status">{{ session('success') }}</div>
    @endif

    @if($promos->isNotEmpty())
        <div class="promo-table-wrap">
            <table class="promo-table">
                <thead>
                    <tr>
                        <th>Nama Promo</th>
                        <th>Produk</th>
                        <th>Diskon</th>
                        <th>Harga Promo</th>
                        <th>Masa Berlaku</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($promos as $promo)
                        <tr>
                            <td>{{ $promo->nama }}</td>
                            <td>
                                {{ $promo->product->nama }}
                                <span class="promo-muted">Harga normal: Rp{{ number_format($promo->product->harga, 0, ',', '.') }}</span>
                            </td>
                            <td>{{ $promo->persentase_diskon }}%</td>
                            <td>Rp{{ number_format($promo->hargaSetelahDiskon((float) $promo->product->harga), 0, ',', '.') }}</td>
                            <td>
                                {{ $promo->mulai_pada->format('d/m/Y H:i') }}
                                <span class="promo-muted">s.d. {{ $promo->berakhir_pada->format('d/m/Y H:i') }}</span>
                            </td>
                            <td><span class="promo-status">{{ $promo->statusLabel() }}</span></td>
                            <td>
                                <div class="promo-actions">
                                    <a class="promo-button" href="{{ route('admin.promos.edit', $promo) }}">Edit</a>
                                    <form action="{{ route('admin.promos.destroy', $promo) }}" method="POST" onsubmit="return confirm('Hapus promo ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="promo-delete" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="promo-empty">Belum ada promo. Buat promo untuk menampilkannya pada halaman toko.</p>
    @endif
</section>
@endsection
