<?php

namespace App\Scrapers;

readonly class ProductData
{
    public function __construct(
        public string $sku,
        public string $name,
        public ?string $brand,
        public float $price,
        public string $url,
        public ?int $volumeMl = null,
    ) {}
}