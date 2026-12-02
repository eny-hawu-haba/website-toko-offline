<style>
    .account-profile {
        margin-top: 30px;
        padding: 24px;
        border: 1px solid #ede7f6;
        border-radius: 12px;
        background: #fff;
    }

    .account-profile h2 {
        margin: 0 0 16px;
        color: #075985;
    }

    .account-profile dl {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        margin: 0;
    }

    .account-profile dt {
        margin-bottom: 5px;
        color: #777;
        font-size: 13px;
    }

    .account-profile dd {
        margin: 0;
        overflow-wrap: anywhere;
        font-weight: 600;
    }

    .account-profile form {
        margin-top: 22px;
    }

    .account-profile button {
        padding: 11px 20px;
        border: 0;
        border-radius: 8px;
        background: #0369a1;
        color: #fff;
        font-weight: 700;
        cursor: pointer;
    }

    .account-profile button:hover {
        background: #075985;
    }
</style>

<section class="account-profile" aria-labelledby="account-profile-heading">
    <h2 id="account-profile-heading">Profil Pengguna</h2>
    <dl>
        <div>
            <dt>Nama</dt>
            <dd>{{ auth()->user()->name }}</dd>
        </div>
        <div>
            <dt>Email</dt>
            <dd>{{ auth()->user()->email }}</dd>
        </div>
        <div>
            <dt>Peran</dt>
            <dd>
                @switch(auth()->user()->role)
                    @case('admin')
                        Admin
                        @break
                    @case('cashier')
                        Kasir
                        @break
                    @default
                        Pelanggan
                @endswitch
            </dd>
        </div>
    </dl>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</section>
