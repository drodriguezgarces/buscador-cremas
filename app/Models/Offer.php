<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = ['product_id', 'store_id', 'sku', 'url', 'price', 'scraped_at'];

    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function store(): BelongsTo   { return $this->belongsTo(Store::class); }
    public function history(): HasMany   { return $this->hasMany(PriceHistory::class); }
}
