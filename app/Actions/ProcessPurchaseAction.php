<?php

namespace App\Actions;

use App\Data\ProcessPurchaseData;
use App\Models\Asset;
use App\Models\AssetPurchase;
use App\Models\AssetRequests;
use App\Models\AssetTax;
use App\Models\MasterTaxType;
use App\Services\AssetNumberGenerator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Lorisleiva\Actions\Concerns\AsAction;

class ProcessPurchaseAction
{
    use AsAction;

    /**
     * Create purchased units, the matching assets, and optional taxes for one request.
     */
    public function handle(ProcessPurchaseData $data): AssetRequests
    {
        return DB::transaction(function () use ($data): AssetRequests {
            $request = AssetRequests::query()->lockForUpdate()->findOrFail($data->requestId);

            if (! in_array($request->purchase_status, ['pending', 'in_progress'], true)) {
                throw ValidationException::withMessages([
                    'purchase' => 'Permintaan ini sudah selesai atau dibatalkan.',
                ]);
            }

            if (! $request->status_request) {
                throw ValidationException::withMessages([
                    'purchase' => 'Permintaan belum disetujui lengkap.',
                ]);
            }

            $itemIds = collect($data->items)->pluck('itemId');

            if ($itemIds->isEmpty()) {
                throw ValidationException::withMessages([
                    'purchase' => 'Tidak ada item yang dipilih untuk dibeli.',
                ]);
            }

            if ($itemIds->count() !== $itemIds->unique()->count()) {
                throw ValidationException::withMessages([
                    'purchase' => 'Item pembelian tidak boleh dikirim lebih dari sekali.',
                ]);
            }

            $requestItems = $request->items()->whereIn('id', $itemIds->all())->get()->keyBy('id');

            if ($requestItems->count() !== $itemIds->count()) {
                throw ValidationException::withMessages([
                    'purchase' => 'Ada item yang bukan milik permintaan ini.',
                ]);
            }

            $purchaseDate = Carbon::parse($data->purchaseDate);

            if ($request->date !== null && $purchaseDate->lt($request->date)) {
                throw ValidationException::withMessages([
                    'purchase' => 'Tanggal pembelian tidak boleh sebelum tanggal permintaan.',
                ]);
            }

            $userId = $data->userId ?? auth()->id();
            $requestTotal = max((int) $request->items()->sum('quantity'), 1);
            $existingPurchaseCount = AssetPurchase::query()
                ->where('assetrequest_id', $request->id)
                ->count();

            $sequentialNumber = AssetPurchase::query()
                ->where('assetrequest_id', $request->id)
                ->whereNotNull('sequence_number')
                ->value('sequence_number');

            if ($sequentialNumber === null) {
                $sequentialNumber = AssetNumberGenerator::reserveYearlySequentialNumber(
                    $purchaseDate->format('Y'),
                );
            }

            $alreadyPurchasedByItem = [];

            foreach ($data->items as $itemData) {
                $requestItem = $requestItems->get($itemData->itemId);
                $alreadyPurchased = AssetPurchase::query()
                    ->where('asset_request_item_id', $requestItem->id)
                    ->count();
                $remaining = max(0, (int) $requestItem->quantity - $alreadyPurchased);
                $unitCount = count($itemData->units);

                if ($itemData->hasTaxes && $itemData->taxes === []) {
                    throw ValidationException::withMessages([
                        'purchase' => 'Pajak untuk '.$requestItem->asset_name.' belum diisi.',
                    ]);
                }

                if ($unitCount < 1) {
                    throw ValidationException::withMessages([
                        'purchase' => 'Setiap item harus memiliki minimal satu unit untuk dibeli.',
                    ]);
                }

                if ($unitCount > $remaining) {
                    throw ValidationException::withMessages([
                        'purchase' => 'Jumlah unit '.$requestItem->asset_name.' melebihi sisa yang belum dibeli ('.$remaining.').',
                    ]);
                }

                $alreadyPurchasedByItem[(string) $requestItem->id] = $alreadyPurchased;
                foreach ($itemData->taxes as $tax) {
                    if ((float) $tax->taxAmount <= 0) {
                        throw ValidationException::withMessages([
                            'purchase' => 'Nilai pajak harus lebih besar dari nol.',
                        ]);
                    }

                    $taxType = MasterTaxType::query()->find($tax->taxTypeId);

                    if ($taxType === null) {
                        throw ValidationException::withMessages([
                            'purchase' => 'Jenis pajak tidak ditemukan.',
                        ]);
                    }

                    if ($taxType->asset_category_id !== null && (string) $taxType->asset_category_id !== (string) $requestItem->category_id) {
                        throw ValidationException::withMessages([
                            'purchase' => 'Jenis pajak tidak sesuai dengan kategori '.$requestItem->asset_name.'.',
                        ]);
                    }
                }
            }

            $globalUnitNumber = $existingPurchaseCount + 1;

            foreach ($data->items as $itemData) {
                $requestItem = $requestItems->get($itemData->itemId);
                $itemPurchasedBefore = $alreadyPurchasedByItem[(string) $requestItem->id];
                $units = $itemData->units;

                foreach ($units as $unitIndex => $unit) {
                    $itemIndex = $unitIndex + 1;
                    $price = (float) $unit->price;
                    $bookValue = $unit->bookValue ?: $price;

                    if ($price <= 0 || $bookValue < 0) {
                        throw ValidationException::withMessages([
                            'purchase' => 'Harga dan nilai buku unit tidak valid.',
                        ]);
                    }

                    $assetNumber = AssetNumberGenerator::generate(
                        $requestItem->category_id,
                        $requestItem->location_id,
                        $purchaseDate,
                        $globalUnitNumber,
                        $sequentialNumber,
                        $requestTotal,
                    );

                    if (! AssetNumberGenerator::reserveNumber($assetNumber)) {
                        throw ValidationException::withMessages([
                            'purchase' => 'Nomor aset '.$assetNumber.' sudah digunakan. Silakan coba lagi.',
                        ]);
                    }

                    AssetPurchase::create([
                        'assetrequest_id' => $request->id,
                        'asset_request_item_id' => $requestItem->id,
                        'document_number' => $request->document_number,
                        'assets_number' => $assetNumber,
                        'asset_name' => $requestItem->asset_name,
                        'category_id' => $requestItem->category_id,
                        'employee_id' => null,
                        'location_id' => $requestItem->location_id,
                        'sub_location_id' => $requestItem->sub_location_id,
                        'brand' => $unit->brand,
                        'purchase_date' => $purchaseDate->toDateString(),
                        'condition_id' => $data->conditionId,
                        'status_id' => $data->statusId,
                        'price' => $price,
                        'book_value' => $bookValue,
                        'book_value_expiry' => $data->bookValueExpiry,
                        'funding_source' => $data->fundingSource,
                        'vendor' => $data->vendor,
                        'purchase_location' => $data->purchaseLocation,
                        'img' => $unit->img,
                        'purchase_notes' => $data->purchaseNotes,
                        'item_index' => $itemIndex,
                        'sequence_number' => $sequentialNumber,
                        'users_id' => $userId,
                        'created_by' => $userId,
                        'updated_by' => $userId,
                    ]);

                    $createdAsset = Asset::create([
                        'assets_number' => $assetNumber,
                        'name' => $requestItem->asset_name,
                        'category_id' => $requestItem->category_id,
                        'brand' => $unit->brand,
                        'purchase_date' => $purchaseDate->toDateString(),
                        'condition_id' => $data->conditionId,
                        'status_id' => $data->statusId,
                        'price' => $price,
                        'funding_source' => $data->fundingSource,
                        'book_value' => $bookValue,
                        'book_value_expiry' => $data->bookValueExpiry,
                        'img' => $unit->img,
                        'desc' => $requestItem->notes ?? $request->desc,
                        'users_id' => $userId,
                        'created_by' => $userId,
                        'updated_by' => $userId,
                    ]);

                    if ($itemPurchasedBefore === 0 && $itemIndex === 1 && $itemData->hasTaxes) {
                        foreach ($itemData->taxes as $tax) {
                            $dueDate = Carbon::parse($tax->dueDate);

                            AssetTax::create([
                                'asset_id' => $createdAsset->id,
                                'tax_type_id' => $tax->taxTypeId,
                                'tax_year' => $dueDate->format('Y'),
                                'tax_amount' => $tax->taxAmount,
                                'due_date' => $tax->dueDate,
                                'payment_status' => 'pending',
                                'approval_status' => 'pending',
                                'penalty_amount' => 0,
                                'notes' => $tax->notes,
                            ]);
                        }
                    }

                    $globalUnitNumber++;
                }
            }

            if ($request->isAllItemsPurchased()) {
                $request->update([
                    'purchase_status' => 'purchased',
                    'purchase_date' => $purchaseDate->toDateString(),
                    'purchase_notes' => $data->purchaseNotes,
                    'updated_by' => $userId,
                ]);
            } else {
                $request->update([
                    'purchase_status' => 'in_progress',
                    'purchase_date' => $purchaseDate->toDateString(),
                    'updated_by' => $userId,
                ]);
            }

            return $request->refresh();
        });
    }
}
