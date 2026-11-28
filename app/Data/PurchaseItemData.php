<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class PurchaseItemData extends Data
{
    /**
     * @param  PurchaseUnitData[]  $units
     * @param  PurchaseTaxData[]  $taxes
     */
    public function __construct(
        public string $itemId,
        public array $units,
        public bool $hasTaxes = false,
        public array $taxes = [],
    ) {}
}
