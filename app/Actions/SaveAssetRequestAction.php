<?php

namespace App\Actions;

use App\Models\AssetRequestItem;
use App\Models\AssetRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaveAssetRequestAction
{
    private const APPROVAL_STAGES = [
        'kepala_sub_bagian',
        'kepala_bagian_umum',
        'kepala_bagian_keuangan',
        'direktur_umum',
        'direktur_utama',
    ];

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array<string, mixed>>  $items
     */
    public function handle(?AssetRequests $request, array $data, array $items): AssetRequests
    {
        return DB::transaction(function () use ($request, $data, $items): AssetRequests {
            $isNew = $request === null;
            $beforeItems = [];

            if ($isNew) {
                $data['purchase_status'] = 'pending';
                $request = AssetRequests::create($data);
            } else {
                $request = AssetRequests::query()->lockForUpdate()->findOrFail($request->getKey());

                if ($request->purchase_status !== 'pending') {
                    throw ValidationException::withMessages([
                        'request' => 'Permintaan yang sudah diproses pembelian tidak dapat diedit.',
                    ]);
                }

                if ($request->purchases()->exists()) {
                    throw ValidationException::withMessages([
                        'request' => 'Permintaan yang sudah memiliki data pembelian tidak dapat diedit.',
                    ]);
                }

                $beforeItems = $this->itemSnapshot($request->items()->get());
                $request->fill($data)->save();
            }

            $this->syncItems($request, $items);

            $afterItems = $this->itemSnapshot($request->items()->get());

            if (! $isNew && $beforeItems !== $afterItems) {
                $request->forceFill(array_fill_keys(self::APPROVAL_STAGES, false))->save();

                activity('request')
                    ->causedBy(auth()->user())
                    ->performedOn($request)
                    ->event('approval_reset')
                    ->log('Persetujuan direset karena daftar barang berubah');
            }

            $request->updateTotals();

            return $request->refresh();
        });
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    private function syncItems(AssetRequests $request, array $items): void
    {
        $existing = $request->items()->get()->keyBy(fn (AssetRequestItem $item): string => (string) $item->getKey());
        $keptIds = [];

        foreach ($items as $item) {
            $payload = [
                'asset_name' => $item['asset_name'],
                'category_id' => $item['category_id'],
                'quantity' => (int) $item['quantity'],
                'purpose' => $item['purpose'],
                'location_id' => $item['location_id'],
                'sub_location_id' => $item['sub_location_id'] ?: null,
                'notes' => $item['notes'] ?: null,
            ];

            $id = $item['id'] ?? null;

            if ($id !== null && $id !== '') {
                $record = $existing->get((string) $id);

                if ($record === null) {
                    throw ValidationException::withMessages([
                        'items' => 'Item permintaan tidak valid atau bukan milik permintaan ini.',
                    ]);
                }

                $record->fill($payload)->save();
                $keptIds[] = (string) $record->getKey();

                continue;
            }

            $created = $request->items()->create($payload);
            $keptIds[] = (string) $created->getKey();
        }

        $removed = $existing->keys()->diff($keptIds);

        if ($removed->isNotEmpty()) {
            $request->items()->whereIn('id', $removed->all())->delete();
        }
    }

    /**
     * @param  \Illuminate\Support\Collection<int, AssetRequestItem>  $items
     * @return array<int, array<string, mixed>>
     */
    private function itemSnapshot($items): array
    {
        return $items
            ->map(fn (AssetRequestItem $item): array => [
                'id' => (string) $item->getKey(),
                'asset_name' => $item->asset_name,
                'category_id' => $item->category_id,
                'quantity' => (int) $item->quantity,
                'purpose' => $item->purpose,
                'location_id' => $item->location_id,
                'sub_location_id' => $item->sub_location_id,
                'notes' => $item->notes,
            ])
            ->sortBy('id')
            ->values()
            ->all();
    }
}
