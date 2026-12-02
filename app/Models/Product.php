<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'kode_produk',
        'merek',
        'ukuran',
        'warna',
        'harga_modal',
        'harga',
        'stok',
        'stok_minimum',
        'deskripsi',
        'status',
        'foto',
    ];

    protected static function booted(): void
    {
        static::created(function (Product $product): void {
            if (filled($product->kode_produk)) {
                return;
            }

            $baseCode = 'PRD-'.str_pad((string) $product->getKey(), 6, '0', STR_PAD_LEFT);
            $code = $baseCode;
            $suffix = 1;

            while (static::query()->where('kode_produk', $code)->exists()) {
                $code = $baseCode.'-'.$suffix;
                $suffix++;
            }

            $product->forceFill([
                'kode_produk' => $code,
            ])->saveQuietly();
        });
    }

    /**
     * @return array<int, string>
     */
    public function availableSizes(): array
    {
        $customSizes = $this->parseOptions($this->ukuran);

        if ($customSizes !== []) {
            return $customSizes;
        }

        $category = Str::lower($this->kategori.' '.$this->nama);

        if (Str::contains($category, ['sepatu', 'sneaker', 'sandal'])) {
            return array_map('strval', range(36, 45));
        }

        if ($this->isGlasses()) {
            return ['S', 'M', 'L'];
        }

        return ['S', 'M', 'L', 'XL', 'XXL'];
    }

    /**
     * @return array<int, string>
     */
    public function availableColors(): array
    {
        return $this->parseOptions($this->warna);
    }

    public function promo(): HasOne
    {
        return $this->hasOne(Promo::class);
    }

    public function promoAktif(): HasOne
    {
        return $this->hasOne(Promo::class)
            ->where('status', 'active')
            ->where('mulai_pada', '<=', now())
            ->where('berakhir_pada', '>=', now());
    }

    public function sizeLabel(string $size): string
    {
        if (! $this->isGlasses()) {
            return $size;
        }

        return match ($size) {
            'S' => 'S (Small): Wajah kecil.',
            'M' => 'M (Medium): Wajah sedang.',
            'L' => 'L (Large): Wajah besar.',
            default => $size,
        };
    }

    public function photoUrl(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        if (Str::startsWith($this->foto, ['https://', 'http://'])) {
            return $this->foto;
        }

        return asset('storage/'.$this->foto);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isLowStock(): bool
    {
        return $this->stok > 0 && $this->stok <= $this->stok_minimum;
    }

    public function isOnPromo(): bool
    {
        return $this->promoAktif !== null;
    }

    public function hargaPromo(): float
    {
        $promo = $this->promoAktif;

        if ($promo === null) {
            return (float) $this->harga;
        }

        return $promo->hargaSetelahDiskon((float) $this->harga);
    }

    public function stockStatusLabel(): string
    {
        if (! $this->isActive()) {
            return 'Tidak aktif';
        }

        return $this->stok > 0 ? 'Tersedia' : 'Habis';
    }

    private function isGlasses(): bool
    {
        return Str::contains(Str::lower($this->kategori.' '.$this->nama), 'kacamata');
    }

    /**
     * @return array<int, string>
     */
    private function parseOptions(?string $options): array
    {
        if (! $options) {
            return [];
        }

        return array_values(array_unique(array_filter(
            array_map('trim', explode(',', $options)),
            static fn (string $option): bool => $option !== '',
        )));
    }
}
