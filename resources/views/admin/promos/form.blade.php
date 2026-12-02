@extends('admin')

@section('title', $promo->exists ? 'Edit Promo' : 'Buat Promo')

@section('admin-content')
<style>
    .admin-promo-form {
        max-width: 760px;
        padding: 26px;
        border-radius: 12px;
        background: #fff;
    }

    .admin-promo-form h2 {
        margin: 0 0 7px;
        color: #4c3b74;
    }

    .admin-promo-form .intro {
        margin: 0 0 22px;
        color: #6b6576;
    }

    .promo-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .promo-fields .wide {
        grid-column: 1 / -1;
    }

    .promo-fields label {
        display: block;
        margin-bottom: 7px;
        font-weight: 700;
    }

    .promo-fields input,
    .promo-fields select {
        width: 100%;
        min-height: 43px;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 7px;
        background: #fff;
        font: inherit;
    }

    .promo-field-error,
    .promo-errors {
        margin-top: 6px;
        color: #075985;
        font-size: 13px;
    }

    .promo-errors {
        margin: 0 0 18px;
        padding: 13px;
        border-radius: 8px;
        background: #ede7f6;
    }

    .promo-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 22px;
    }

    .promo-submit,
    .promo-back {
        display: inline-block;
        padding: 11px 16px;
        border: 0;
        border-radius: 7px;
        background: #0369a1;
        color: #fff;
        font: inherit;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .promo-back {
        background: #ede7f6;
        color: #4c3b74;
    }

    @media (max-width: 560px) {
        .promo-fields {
            grid-template-columns: 1fr;
        }

        .promo-fields .wide {
            grid-column: auto;
        }
    }
</style>

<section class="admin-promo-form">
    <h2>{{ $promo->exists ? 'Edit Promo' : 'Buat Promo Baru' }}</h2>
    <p class="intro">Harga promo dihitung otomatis dari harga produk dan persentase diskon.</p>

    @if($errors->any())
        <div class="promo-errors" role="alert">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $promo->exists ? route('admin.promos.update', $promo) : route('admin.promos.store') }}" method="POST">
        @csrf
        @if($promo->exists)
            @method('PUT')
        @endif

        <div class="promo-fields">
            <div class="wide">
                <label for="nama">Nama Promo</label>
                <input id="nama" name="nama" value="{{ old('nama', $promo->nama) }}" maxlength="255" required>
                @error('nama')
                    <div class="promo-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="wide">
                <label for="product_id">Produk</label>
                <select id="product_id" name="product_id" required>
                    <option value="">Pilih produk</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" @selected((string) old('product_id', $promo->product_id) === (string) $product->id)>
                            {{ $product->nama }} — Rp{{ number_format($product->harga, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                @error('product_id')
                    <div class="promo-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="persentase_diskon">Persentase Diskon (%)</label>
                <input id="persentase_diskon" type="number" name="persentase_diskon" value="{{ old('persentase_diskon', $promo->persentase_diskon) }}" min="1" max="100" step="1" required>
                @error('persentase_diskon')
                    <div class="promo-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="status">Status Promo</label>
                <select id="status" name="status" required>
                    <option value="active" @selected(old('status', $promo->status ?? 'active') === 'active')>Aktif</option>
                    <option value="inactive" @selected(old('status', $promo->status) === 'inactive')>Nonaktif</option>
                </select>
                @error('status')
                    <div class="promo-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="mulai_pada">Tanggal &amp; Waktu Mulai</label>
                <input id="mulai_pada" type="datetime-local" name="mulai_pada" value="{{ old('mulai_pada', $promo->mulai_pada?->format('Y-m-d\TH:i')) }}" required>
                @error('mulai_pada')
                    <div class="promo-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="berakhir_pada">Tanggal &amp; Waktu Berakhir</label>
                <input id="berakhir_pada" type="datetime-local" name="berakhir_pada" value="{{ old('berakhir_pada', $promo->berakhir_pada?->format('Y-m-d\TH:i')) }}" required>
                @error('berakhir_pada')
                    <div class="promo-field-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="promo-actions">
            <button class="promo-submit" type="submit">{{ $promo->exists ? 'Simpan Perubahan' : 'Buat Promo' }}</button>
            <a class="promo-back" href="{{ route('admin.promos.index') }}">Kembali</a>
        </div>
    </form>
</section>
@endsection
