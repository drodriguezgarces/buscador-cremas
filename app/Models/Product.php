<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['name', 'brand', 'volume_ml', 'ean', 'weight_g'];

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }
}
