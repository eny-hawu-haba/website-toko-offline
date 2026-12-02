<style>
    .global-back-button {
        position: fixed;
        top: 15px;
        left: 18px;
        z-index: 9999;
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #4c3b74;
        color: white;
        border-radius: 50%;
        text-decoration: none;
        font-size: 29px;
        box-shadow: 0 3px 12px rgba(0,0,0,.2);
        transition: .3s;
    }

    .global-back-button:hover {
        background: #0369a1;
        transform: translateX(-3px);
    }
</style>

<a href="{{ route('home') }}"
   class="global-back-button"
   title="Kembali ke Beranda"
   aria-label="Kembali ke Beranda">
    &#e0f2fe;
</a>
