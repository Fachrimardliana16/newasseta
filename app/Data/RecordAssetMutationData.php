<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class RecordAssetMutationData extends Data
{
    public function __construct(
        public string $assetId,
        public string $mutationsNumber,
        public string $mutationDate,
        public string $transactionStatusId,
        public string $employeesId,
        public string $locationId,
        public ?string $subLocationId,
        public ?string $conditionId = null,
        public ?string $desc = null,
        public ?string $scanDoc = null,
        public ?string $userId = null,
    ) {}
}
