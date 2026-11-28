<?php

namespace App\Actions;

use App\Data\RecordAssetMaintenanceData;
use App\Models\AssetMaintenance;
use Lorisleiva\Actions\Concerns\AsAction;

class RecordAssetMaintenanceAction
{
    use AsAction;

    /**
     * Create a maintenance/repair record for an asset.
     */
    public function handle(RecordAssetMaintenanceData $data): AssetMaintenance
    {
        return AssetMaintenance::create([
            'maintenance_date' => $data->maintenanceDate,
            'assets_id' => $data->assetId,
            'service_type' => $data->serviceType,
            'location_service' => $data->locationService,
            'service_cost' => $data->serviceCost,
            'desc' => $data->desc,
            'invoice_file' => $data->invoiceFile,
            'users_id' => $data->userId ?? auth()->id(),
        ]);
    }
}
