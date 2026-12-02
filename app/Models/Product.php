<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category',
        'category_id',
        'description',
        'price',
        'stock',
        'image',
        'is_active',
    ];

   public function categoryRelation(): BelongsTo
{
    return $this->belongsTo(Category::class, 'category_id');
}

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (! str_contains($this->image, '/')) {
            return asset('images/promo/'.$this->image);
        }

        if (str_starts_with($this->image, 'promo/')) {
            return asset('images/'.$this->image);
        }

        return asset('storage/'.$this->image);
    }
}
