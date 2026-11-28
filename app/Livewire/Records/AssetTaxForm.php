<?php

namespace App\Livewire\Records;

use App\Models\Asset;
use App\Models\AssetTax;
use App\Models\MasterTaxType;
use App\Support\MasterOptions;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Form Pajak')]
class AssetTaxForm extends RecordForm
{
    protected function config(): array
    {
        return [
            'model' => AssetTax::class,
            'permission' => 'asset::tax',
            'title' => 'Pajak Aset',
            'singular' => 'Pajak',
            'index_route' => 'app.taxes.index',
            'sections' => [
                [
                    'title' => 'Informasi Pajak',
                    'description' => 'Aset, jenis pajak, dan nominal yang harus dibayar.',
                    'fields' => [
                        [
                            'key' => 'asset_id',
                            'label' => 'Aset',
                            'type' => 'select',
                            'required' => true,
                            'exists' => ['assets', 'id'],
                            'edit_disabled' => true,
                            'options' => function (self $component) {
                                $currentAssetId = $component->form['asset_id'] ?? null;

                                return Asset::query()
                                    ->when($currentAssetId, fn ($query) => $query->where(function ($query) use ($currentAssetId) {
                                        $query->whereKey($currentAssetId)
                                            ->orWhereHas('assetsStatus', fn ($query) => $query->where('is_active', true));
                                    }), fn ($query) => $query->whereHas('assetsStatus', fn ($query) => $query->where('is_active', true)))
                                    ->orderBy('assets_number')
                                    ->get()
                                    ->mapWithKeys(fn (Asset $asset) => [$asset->id => $asset->assets_number.' - '.$asset->name])
                                    ->all();
                            },
                        ],
                        [
                            'key' => 'tax_type_id',
                            'label' => 'Jenis Pajak',
                            'type' => 'select',
                            'required' => true,
                            'exists' => ['master_tax_types', 'id'],
                            'options' => function (self $component) {
                                $assetId = $component->form['asset_id'] ?? null;
                                $categoryId = $assetId ? Asset::find($assetId)?->category_id : null;
                                $currentId = $component->recordId !== null
                                    ? AssetTax::query()->find($component->recordId)?->tax_type_id
                                    : null;

                                return MasterOptions::taxTypes()
                                    ->when($categoryId, fn ($collection) => $collection->where('asset_category_id', $categoryId))
                                    ->when($currentId, fn ($collection, $id) => $collection->push(MasterTaxType::query()->find($id))->filter())
                                    ->pluck('name', 'id')
                                    ->all();
                            },
                        ],
                        [
                            'key' => 'tax_year',
                            'label' => 'Tahun Pajak',
                            'type' => 'number',
                            'required' => true,
                            'min' => 2000,
                            'max_value' => 2100,
                            'step' => 1,
                            'default' => fn () => (int) now()->year,
                        ],
                        [
                            'key' => 'tax_amount',
                            'label' => 'Nilai Pajak',
                            'type' => 'number',
                            'required' => true,
                            'min' => 0,
                            'default' => 0,
                        ],
                    ],
                ],
                [
                    'title' => 'Tanggal & Status',
                    'description' => 'Jatuh tempo, pembayaran, dan status pajak.',
                    'fields' => [
                        [
                            'key' => 'due_date',
                            'label' => 'Tanggal Jatuh Tempo',
                            'type' => 'date',
                            'required' => true,
                            'default' => fn () => now()->addYear()->toDateString(),
                        ],
                        [
                            'key' => 'payment_date',
                            'label' => 'Tanggal Pembayaran',
                            'type' => 'date',
                        ],
                        [
                            'key' => 'payment_status',
                            'label' => 'Status Pembayaran',
                            'type' => 'select',
                            'required' => true,
                            'default' => 'pending',
                            'options' => [
                                'pending' => 'Menunggu Pembayaran',
                                'paid' => 'Sudah Dibayar',
                                'overdue' => 'Terlambat',
                                'cancelled' => 'Dibatalkan',
                            ],
                        ],
                        [
                            'key' => 'notes',
                            'label' => 'Catatan',
                            'type' => 'textarea',
                            'rows' => 3,
                            'col_span' => 2,
                        ],
                    ],
                ],
            ],
        ];
    }

    protected function onFieldUpdated(string $key, mixed $value): void
    {
        if ($key === 'asset_id') {
            $this->form['tax_type_id'] = '';
        }

        if ($key === 'tax_type_id' && $value) {
            $taxType = MasterTaxType::query()->find($value);

            if ($taxType) {
                $year = (int) ($this->form['tax_year'] ?? now()->year);
                $this->form['due_date'] = now()
                    ->setYear($year)
                    ->addMonths($taxType->period_in_months)
                    ->toDateString();
            }
        }
    }

    protected function persist(array $data): void
    {
        if ($this->recordId !== null) {
            $record = AssetTax::query()->findOrFail($this->recordId);
            $record->fill($data)->save();

            return;
        }

        $data['penalty_amount'] = 0;
        $data['overdue_days'] = 0;

        AssetTax::create($data);
    }
}
