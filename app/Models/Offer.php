<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Offer extends Model
{
     protected $fillable = ['product_id', 'store_id', 'sku', 'url', 'price', 'scraped_at'];

    protected function casts(): array
    {
        return ['scraped_at' => 'datetime'];
    }

    protected function pricePer100ml(): Attribute
    {
        return Attribute::get(function () {
            $volume = $this->product?->volume_ml;

            return $volume ? round((float) $this->price / $volume * 100, 2) : null;
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function history(): HasMany
    {
        return $this->hasMany(PriceHistory::class);
    }
}
