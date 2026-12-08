<?php

namespace App\Livewire\Records;

use App\Actions\RecordAssetMutationAction;
use App\Data\RecordAssetMutationData;
use App\Models\Asset;
use App\Models\AssetMutation;
use App\Support\MasterOptions;
use App\Support\Wib;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Form Mutasi')]
class AssetMutationForm extends RecordForm
{
    protected function config(): array
    {
        return [
            'model' => AssetMutation::class,
            'permission' => 'asset::mutation',
            'title' => 'Mutasi Aset',
            'singular' => 'Mutasi',
            'index_route' => 'app.mutations.index',
            'sections' => [
                [
                    'title' => 'Informasi Mutasi',
                    'description' => 'Nomor dan tanggal dokumen mutasi.',
                    'fields' => [
                        [
                            'key' => 'mutations_number',
                            'label' => 'Nomor Mutasi',
                            'type' => 'text',
                            'required' => true,
                            'max' => 255,
                            'default' => fn () => 'MUT-'.now()->format('YmdHis'),
                        ],
                        [
                            'key' => 'mutation_date',
                            'label' => 'Tanggal Mutasi',
                            'type' => 'date',
                            'required' => true,
                            'default' => fn () => Wib::now()->toDateString(),
                        ],
                    ],
                ],
                [
                    'title' => 'Aset & Tujuan',
                    'description' => 'Jenis mutasi ditentukan otomatis dari posisi aset saat ini.',
                    'fields' => [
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
                                    ->where(function ($query) use ($currentAssetId) {
                                        $query->whereHas('assetsStatus', fn ($query) => $query->where('is_active', true));

                                        if ($currentAssetId) {
                                            $query->orWhere('id', $currentAssetId);
                                        }
                                    })
                                    ->orderBy('assets_number')
                                    ->get()
                                    ->mapWithKeys(fn (Asset $asset) => [$asset->id => $asset->assets_number.' - '.$asset->name])
                                    ->all();
                            },
                        ],
                        [
                            'key' => 'mutation_type_label',
                            'label' => 'Jenis Mutasi',
                            'type' => 'display',
                            'save' => false,
                            'help' => 'Ditentukan otomatis: keluar bila aset di gudang, masuk bila aset sedang di luar.',
                        ],
                        [
                            'key' => 'employees_id',
                            'label' => 'Pemegang / Penanggung Jawab',
                            'type' => 'select',
                            'required' => true,
                            'exists' => ['employees', 'id'],
                            'options' => fn () => MasterOptions::employees()->pluck('name', 'id')->all(),
                        ],
                        [
                            'key' => 'location_id',
                            'label' => 'Lokasi Tujuan',
                            'type' => 'select',
                            'required' => true,
                            'exists' => ['master_assets_locations', 'id'],
                            'options' => fn () => MasterOptions::locations()->pluck('name', 'id')->all(),
                        ],
                        [
                            'key' => 'sub_location_id',
                            'label' => 'Sub Lokasi',
                            'type' => 'select',
                            'required' => true,
                            'exists' => ['master_assets_sub_locations', 'id'],
                            'options' => function (self $component) {
                                $locationId = $component->form['location_id'] ?? null;
                                $currentId = $component->form['sub_location_id'] ?? null;

                                return MasterOptions::subLocations()
                                    ->when($locationId, fn ($collection) => $collection->where('location_id', $locationId))
                                    ->when(! $locationId && $currentId, fn ($collection) => $collection->where('id', $currentId))
                                    ->pluck('name', 'id')
                                    ->all();
                            },
                        ],
                        [
                            'key' => 'desc',
                            'label' => 'Catatan Mutasi',
                            'type' => 'textarea',
                            'rows' => 3,
                            'col_span' => 2,
                        ],
                    ],
                ],
            ],
        ];
    }

    protected function afterMount(?Model $record): void
    {
        if ($record instanceof AssetMutation) {
            $this->form['mutation_type_label'] = $record->transactionStatus?->name ?? '';
        }
    }

    protected function onFieldUpdated(string $key, mixed $value): void
    {
        if ($key === 'assets_id') {
            $asset = $value ? Asset::find($value) : null;

            $this->form['mutation_type_label'] = $asset
                ? (RecordAssetMutationAction::isCurrentlyOut($asset) ? 'Transaksi Masuk' : 'Transaksi Keluar')
                : '';
        }

        if ($key === 'location_id') {
            $this->form['sub_location_id'] = '';
        }
    }

    protected function persist(array $data): void
    {
        $asset = Asset::query()->findOrFail($data['assets_id']);
        $isCurrentlyOut = RecordAssetMutationAction::isCurrentlyOut($asset);

        if ($this->recordId !== null) {
            $record = AssetMutation::query()->findOrFail($this->recordId);
            $record->fill($data);
            $record->forceFill(['updated_by' => auth()->id()])->save();

            return;
        }

        $transactionStatusId = RecordAssetMutationAction::resolveTransactionStatusId($isCurrentlyOut);

        if (! $transactionStatusId) {
            throw ValidationException::withMessages([
                'form' => 'Master status transaksi belum lengkap (Transaksi Masuk / Transaksi Keluar).',
            ]);
        }

        RecordAssetMutationAction::run(new RecordAssetMutationData(
            assetId: (string) $data['assets_id'],
            mutationsNumber: (string) $data['mutations_number'],
            mutationDate: (string) $data['mutation_date'],
            transactionStatusId: $transactionStatusId,
            employeesId: (string) $data['employees_id'],
            locationId: (string) $data['location_id'],
            subLocationId: (string) $data['sub_location_id'],
            conditionId: $asset->condition_id,
            desc: $data['desc'] ?? null,
            userId: auth()->id(),
        ));
    }
}
