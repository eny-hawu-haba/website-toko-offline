<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Promo extends Model
{
    protected $fillable = [
        'product_id',
        'nama',
        'persentase_diskon',
        'mulai_pada',
        'berakhir_pada',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'mulai_pada' => 'datetime',
            'berakhir_pada' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function statusLabel(): string
    {
        if ($this->status !== 'active') {
            return 'Nonaktif';
        }

        if ($this->mulai_pada->isFuture()) {
            return 'Terjadwal';
        }

        if ($this->berakhir_pada->isPast()) {
            return 'Berakhir';
        }

        return 'Aktif';
    }

    public function hargaSetelahDiskon(float $hargaNormal): float
    {
        return round($hargaNormal * (100 - $this->persentase_diskon) / 100, 2);
    }
}
