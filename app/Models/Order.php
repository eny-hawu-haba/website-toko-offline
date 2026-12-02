<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'cashier_id',
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'notes',
        'payment_method',
        'payment_status',
        'status',
        'total',
        'sales_channel',
        'cash_received',
        'change_given',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function paymentStatusLabel(): string
    {
        if ($this->payment_status === 'paid') {
            return 'Lunas';
        }

        return $this->payment_method === 'COD'
            ? 'Belum Dibayar (COD)'
            : 'Menunggu Konfirmasi';
    }

    public function paymentStatusDescription(): string
    {
        if ($this->payment_status === 'paid') {
            return 'Pembayaran telah diterima dan dikonfirmasi oleh toko.';
        }

        return $this->payment_method === 'COD'
            ? 'Pembayaran dilakukan saat barang diterima.'
            : 'Pesanan menunggu konfirmasi Admin setelah pembayaran diterima.';
    }
}
