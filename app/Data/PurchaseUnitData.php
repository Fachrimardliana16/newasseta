<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class PurchaseUnitData extends Data
{
    public function __construct(
        public ?string $brand,
        public float $price,
        public float $bookValue,
        public ?string $img = null,
    ) {}
}
