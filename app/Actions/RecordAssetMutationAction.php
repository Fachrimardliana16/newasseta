<?php

namespace App\Actions;

use App\Data\RecordAssetMutationData;
use App\Models\Asset;
use App\Models\AssetMutation;
use App\Models\MasterAssetsTransactionStatus;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\Concerns\AsAction;

class RecordAssetMutationAction
{
    use AsAction;

    /**
     * Create a mutation row and mirror its type onto the asset's transaction status.
     */
    public function handle(RecordAssetMutationData $data): AssetMutation
    {
        return DB::transaction(function () use ($data): AssetMutation {
            $asset = Asset::query()->lockForUpdate()->findOrFail($data->assetId);

            $mutation = AssetMutation::create([
                'mutations_number' => $data->mutationsNumber,
                'mutation_date' => $data->mutationDate,
                'transaction_status_id' => $data->transactionStatusId,
                'assets_id' => $asset->id,
                'assets_number' => $asset->assets_number,
                'name' => $asset->name,
                'condition_id' => $data->conditionId ?? $asset->condition_id,
                'employees_id' => $data->employeesId,
                'location_id' => $data->locationId,
                'sub_location_id' => $data->subLocationId,
                'scan_doc' => $data->scanDoc,
                'desc' => $data->desc,
                'users_id' => $data->userId ?? auth()->id(),
            ]);

            $asset->update([
                'transaction_status_id' => $data->transactionStatusId,
            ]);

            return $mutation;
        });
    }

    /**
     * True when the asset has more outgoing than incoming mutations.
     */
    public static function isCurrentlyOut(Asset $asset): bool
    {
        $keluar = AssetMutation::query()
            ->where('assets_id', $asset->id)
            ->whereHas('transactionStatus', fn ($query) => $query->where('name', 'Transaksi Keluar'))
            ->count();

        $masuk = AssetMutation::query()
            ->where('assets_id', $asset->id)
            ->whereHas('transactionStatus', fn ($query) => $query->where('name', 'Transaksi Masuk'))
            ->count();

        return $keluar > $masuk;
    }

    /**
     * Resolve the only valid next mutation type for the asset's current position.
     */
    public static function resolveTransactionStatusId(bool $isCurrentlyOut): ?string
    {
        return MasterAssetsTransactionStatus::query()
            ->where('name', $isCurrentlyOut ? 'Transaksi Masuk' : 'Transaksi Keluar')
            ->value('id');
    }
}
