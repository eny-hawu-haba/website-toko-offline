@extends('admin')

@section('title', 'Pengaturan Website')

@section('admin-content')
<style>
    .admin-settings {
        color: #4c3b74;
    }

    .admin-settings .page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
    }

    .admin-settings .back,
    .admin-settings button {
        display: inline-block;
        padding: 12px 18px;
        border: 0;
        border-radius: 8px;
        background: #0369a1;
        color: white;
        cursor: pointer;
        font-weight: 700;
        text-decoration: none;
    }

    .admin-settings .back:hover,
    .admin-settings button:hover {
        background: #0369a1;
    }

    .admin-settings .form-card {
        margin-bottom: 20px;
        padding: 24px;
        border-radius: 12px;
        background: white;
        box-shadow: 0 3px 10px rgba(0, 0, 0, .05);
    }

    .admin-settings .form-card h2 {
        margin: 0 0 20px;
    }

    .admin-settings .fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .admin-settings .field-wide {
        grid-column: 1 / -1;
    }

    .admin-settings label {
        display: block;
        margin-bottom: 7px;
        font-weight: 700;
    }

    .admin-settings input,
    .admin-settings textarea {
        width: 100%;
        padding: 11px;
        border: 1px solid #ddd;
        border-radius: 7px;
        font: inherit;
    }

    .admin-settings textarea {
        min-height: 90px;
        resize: vertical;
    }

    .admin-settings .notice,
    .admin-settings .errors {
        margin-bottom: 20px;
        padding: 14px;
        border-radius: 8px;
    }

    .admin-settings .notice {
        background: #ede7f6;
        color: #4c3b74;
    }

    .admin-settings .errors {
        background: #ede7f6;
        color: #075985;
    }

    .admin-settings .save {
        margin-top: 4px;
    }

    @media (max-width: 600px) {
        .admin-settings .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .admin-settings .fields {
            grid-template-columns: 1fr;
        }

        .admin-settings .field-wide {
            grid-column: auto;
        }
    }
</style>

<section class="admin-settings">
    <div class="page-heading">
        <h1>Pengaturan Website</h1>
    </div>

    @if(session('success'))
        <div class="notice" role="status">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="errors" role="alert">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <section class="form-card" aria-labelledby="store-information-heading">
            <h2 id="store-information-heading">Informasi Toko</h2>
            <div class="fields">
                <div>
                    <label for="store_name">Nama toko</label>
                    <input id="store_name" name="store_name" value="{{ old('store_name', $settings->store_name) }}" maxlength="100" required>
                </div>
                <div>
                    <label for="tagline">Slogan</label>
                    <input id="tagline" name="tagline" value="{{ old('tagline', $settings->tagline) }}" maxlength="255" required>
                </div>
                <div>
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $settings->email) }}" maxlength="255" required>
                </div>
                <div>
                    <label for="phone">Nomor handphone</label>
                    <input id="phone" name="phone" value="{{ old('phone', $settings->phone) }}" maxlength="30" required>
                </div>
                <div class="field-wide">
                    <label for="address">Alamat</label>
                    <textarea id="address" name="address" maxlength="1000" required>{{ old('address', $settings->address) }}</textarea>
                </div>
                <div class="field-wide">
                    <label for="operating_hours">Jam operasional</label>
                    <input id="operating_hours" name="operating_hours" value="{{ old('operating_hours', $settings->operating_hours) }}" maxlength="255" required>
                </div>
            </div>
        </section>

        <section class="form-card" aria-labelledby="homepage-heading">
            <h2 id="homepage-heading">Konten Beranda</h2>
            <div class="fields">
                <div class="field-wide">
                    <label for="hero_eyebrow">Teks kecil di atas judul</label>
                    <input id="hero_eyebrow" name="hero_eyebrow" value="{{ old('hero_eyebrow', $settings->hero_eyebrow) }}" maxlength="100" required>
                </div>
                <div>
                    <label for="hero_title">Judul utama</label>
                    <input id="hero_title" name="hero_title" value="{{ old('hero_title', $settings->hero_title) }}" maxlength="100" required>
                </div>
                <div>
                    <label for="hero_highlight">Sorotan judul</label>
                    <input id="hero_highlight" name="hero_highlight" value="{{ old('hero_highlight', $settings->hero_highlight) }}" maxlength="100" required>
                </div>
                <div class="field-wide">
                    <label for="hero_description">Deskripsi utama</label>
                    <textarea id="hero_description" name="hero_description" maxlength="1000" required>{{ old('hero_description', $settings->hero_description) }}</textarea>
                </div>
                <div class="field-wide">
                    <label for="promo_title">Judul bagian promosi</label>
                    <input id="promo_title" name="promo_title" value="{{ old('promo_title', $settings->promo_title) }}" maxlength="255" required>
                </div>
                <div class="field-wide">
                    <label for="promo_description">Deskripsi bagian promosi</label>
                    <textarea id="promo_description" name="promo_description" maxlength="1000" required>{{ old('promo_description', $settings->promo_description) }}</textarea>
                </div>
            </div>
        </section>

        <button type="submit" class="save">Simpan Pengaturan</button>
    </form>
</section>
@endsection
