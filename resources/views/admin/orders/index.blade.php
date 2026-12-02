@extends('admin')

@section('title', 'Riwayat Pembeli')

@section('admin-content')
<style>
    .admin-orders {
        color: #4c3b74;
    }

    .admin-orders .order {
        margin: 18px 0;
        padding: 22px;
        border-radius: 12px;
        background: white;
        box-shadow: 0 3px 12px #0000000a;
    }

    .admin-orders .order-head,
    .admin-orders .line {
        display: flex;
        justify-content: space-between;
        gap: 20px;
    }

    .admin-orders .order-head {
        padding-bottom: 14px;
        border-bottom: 1px solid #eee;
    }

    .admin-orders .muted {
        color: #666;
        line-height: 1.6;
    }

    .admin-orders .line {
        padding: 8px 0;
    }

    .admin-orders .pill {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #ede7f6;
        color: #4c3b74;
        font-size: 12px;
    }

    .admin-orders .pagination {
        margin: 22px 0;
    }

    .admin-orders .success {
        padding: 14px;
        margin: 18px 0;
        border-radius: 8px;
        background: #ede7f6;
        color: #4c3b74;
    }

    .admin-orders .confirm {
        margin-top: 12px;
        padding: 10px 14px;
        border: 0;
        border-radius: 7px;
        background: #0369a1;
        color: white;
        font-weight: 700;
        cursor: pointer;
    }

    @media(max-width: 650px) {
        .admin-orders .order-head,
        .admin-orders .line {
            flex-direction: column;
            gap: 6px;
        }
    }
</style>

<section class="admin-orders">
    <h1>Riwayat Pembeli</h1>
    <p class="muted">Daftar pesanan tersimpan berdasarkan waktu terbaru.</p>
    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif
    @forelse($orders as $order)
        <article class="order">
            <div class="order-head">
                <div>
                    <strong>{{ $order->order_number }}</strong>
                    <div class="muted">{{ $order->created_at->format('d M Y, H:i') }}</div>
                </div>
                <div>
                    <span class="pill">{{ $order->sales_channel === 'in_store' ? 'Transaksi Kasir' : 'Pesanan Online' }}</span>
                    <span class="pill">{{ $order->status }}</span>
                    <span class="pill">{{ $order->paymentStatusLabel() }}</span>
                </div>
            </div>
            <p><strong>{{ $order->customer_name }}</strong> · {{ $order->customer_email }} · {{ $order->customer_phone }}</p>
            <p class="muted">{{ $order->shipping_address }}</p>
            @foreach($order->items as $item)
                <div class="line">
                    <span>{{ $item->product_name }} · Ukuran {{ $item->size ?? '-' }} × {{ $item->quantity }}</span>
                    <span>Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                </div>
            @endforeach
            <div class="line"><strong>{{ $order->payment_method }}</strong><strong>Total: Rp{{ number_format($order->total, 0, ',', '.') }}</strong></div>
            @if($order->payment_status !== 'paid')
                <form action="{{ route('admin.orders.confirm-payment', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="confirm" type="submit">Konfirmasi pembayaran</button>
                </form>
            @endif
        </article>
    @empty
        <article class="order">Belum ada pesanan pembeli.</article>
    @endforelse
    <div class="pagination">{{ $orders->links() }}</div>
</section>
@endsection
