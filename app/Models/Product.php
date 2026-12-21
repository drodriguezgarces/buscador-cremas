<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'brand', 'volume_ml', 'ean'];

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }
}
