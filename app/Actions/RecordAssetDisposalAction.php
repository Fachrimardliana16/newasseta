<?php

namespace App\Actions;

use App\Data\RecordAssetDisposalData;
use App\Models\Asset;
use App\Models\AssetDisposal;
use App\Models\MasterAssetsStatus;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\Concerns\AsAction;

class RecordAssetDisposalAction
{
    use AsAction;

    /**
     * Create a disposal row and mark the asset inactive.
     */
    public function handle(RecordAssetDisposalData $data): AssetDisposal
    {
        return DB::transaction(function () use ($data): AssetDisposal {
            $asset = Asset::query()->lockForUpdate()->findOrFail($data->assetId);

            $disposal = AssetDisposal::create([
                'disposals_number' => $data->disposalsNumber,
                'disposal_date' => $data->disposalDate,
                'assets_id' => $asset->id,
                'book_value' => $data->bookValue,
                'disposal_value' => $data->disposalValue,
                'disposal_reason' => $data->disposalReason,
                'disposal_process' => $data->disposalProcess,
                'employee_id' => $data->employeeId,
                'petugas_id' => $data->petugasId,
                'kepala_sub_bagian_id' => $data->kepalaSubBagianId,
                'direktur_id' => $data->direkturId,
                'disposal_notes' => $data->disposalNotes,
                'docs' => $data->docs,
                'users_id' => $data->userId ?? auth()->id(),
            ]);

            $inactiveStatus = MasterAssetsStatus::query()
                ->where('name', 'Inactive')
                ->first();

            if ($inactiveStatus) {
                $asset->update(['status_id' => $inactiveStatus->id]);
            }

            return $disposal;
        });
    }
}
