<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class ProcessPurchaseData extends Data
{
    /**
     * @param  PurchaseItemData[]  $items
     */
    public function __construct(
        public string $requestId,
        public string $purchaseDate,
        public string $conditionId,
        public string $statusId,
        public string $fundingSource,
        public ?string $bookValueExpiry,
        public ?string $purchaseLocation,
        public ?string $vendor,
        public ?string $purchaseNotes,
        public ?string $userId,
        public array $items,
    ) {}
}
