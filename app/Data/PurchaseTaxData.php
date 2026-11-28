<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class PurchaseTaxData extends Data
{
    public function __construct(
        public int $taxTypeId,
        public float $taxAmount,
        public string $dueDate,
        public ?string $notes = null,
    ) {}
}
