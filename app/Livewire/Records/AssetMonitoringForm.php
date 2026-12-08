<?php

namespace App\Livewire\Records;

use App\Models\Asset;
use App\Models\AssetMonitoring;
use App\Support\MasterOptions;
use App\Support\Wib;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Form Monitoring')]
class AssetMonitoringForm extends RecordForm
{
    protected function config(): array
    {
        return [
            'model' => AssetMonitoring::class,
            'permission' => 'asset::monitoring',
            'title' => 'Monitoring Aset',
            'singular' => 'Monitoring',
            'index_route' => 'app.monitorings.index',
            'sections' => [
                [
                    'title' => 'Data Monitoring',
                    'description' => 'Aset yang diperiksa dan kondisi terbarunya.',
                    'fields' => [
                        [
                            'key' => 'monitoring_date',
                            'label' => 'Tanggal Monitoring',
                            'type' => 'date',
                            'required' => true,
                            'default' => fn () => Wib::now()->toDateString(),
                        ],
                        [
                            'key' => 'assets_id',
                            'label' => 'Aset',
                            'type' => 'select',
                            'required' => true,
                            'exists' => ['assets', 'id'],
                            'edit_disabled' => true,
                            'options' => function (self $component) {
                                $currentAssetId = $component->form['assets_id'] ?? null;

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
                            'key' => 'assets_number',
                            'label' => 'Nomor Aset',
                            'type' => 'display',
                            'col_span' => 1,
                        ],
                        [
                            'key' => 'name',
                            'label' => 'Nama Aset',
                            'type' => 'display',
                        ],
                        [
                            'key' => 'old_condition_id',
                            'label' => 'Kondisi Lama',
                            'type' => 'select',
                            'required' => true,
                            'exists' => ['master_assets_condition', 'id'],
                            'disabled' => true,
                            'options' => fn () => MasterOptions::conditions()->pluck('name', 'id')->all(),
                            'help' => 'Terisi otomatis dari kondisi aset saat ini.',
                        ],
                        [
                            'key' => 'new_condition_id',
                            'label' => 'Kondisi Baru',
                            'type' => 'select',
                            'required' => true,
                            'exists' => ['master_assets_condition', 'id'],
                            'options' => fn () => MasterOptions::conditions()->pluck('name', 'id')->all(),
                        ],
                        [
                            'key' => 'desc',
                            'label' => 'Keterangan',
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
        if ($key !== 'assets_id') {
            return;
        }

        $asset = $value ? Asset::find($value) : null;

        $this->form['assets_number'] = $asset?->assets_number ?? '';
        $this->form['name'] = $asset?->name ?? '';
        $this->form['old_condition_id'] = $asset?->condition_id ?? '';
    }

    protected function persist(array $data): void
    {
        if ($this->recordId !== null) {
            $record = AssetMonitoring::query()->findOrFail($this->recordId);
            $record->fill($data);
            $record->forceFill(['updated_by' => auth()->id()])->save();

            return;
        }

        $data['user_id'] = auth()->id();
        $data['users_id'] = auth()->id();
        $data['created_by'] = auth()->id();

        AssetMonitoring::create($data);
    }
}
