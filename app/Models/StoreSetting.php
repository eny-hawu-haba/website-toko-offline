<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = [
        'store_name',
        'tagline',
        'email',
        'phone',
        'address',
        'operating_hours',
        'hero_eyebrow',
        'hero_title',
        'hero_highlight',
        'hero_description',
        'promo_title',
        'promo_description',
    ];

    public static function current(): self
    {
        return static::query()->findOrFail(1);
    }
}
