<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class RecordAssetMaintenanceData extends Data
{
    public function __construct(
        public string $assetId,
        public string $maintenanceDate,
        public string $serviceType,
        public string $locationService,
        public float $serviceCost,
        public ?string $desc = null,
        public ?string $invoiceFile = null,
        public ?string $userId = null,
    ) {}
}
