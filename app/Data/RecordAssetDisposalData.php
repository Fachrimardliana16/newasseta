<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class RecordAssetDisposalData extends Data
{
    public function __construct(
        public string $assetId,
        public string $disposalsNumber,
        public string $disposalDate,
        public float $bookValue,
        public float $disposalValue,
        public string $disposalReason,
        public string $disposalProcess,
        public ?string $employeeId = null,
        public ?string $petugasId = null,
        public ?string $kepalaSubBagianId = null,
        public ?string $direkturId = null,
        public ?string $disposalNotes = null,
        public ?string $docs = null,
        public ?string $userId = null,
    ) {}
}
