<?php

namespace App\Livewire\Records;

use App\Actions\RecordAssetMaintenanceAction;
use App\Data\RecordAssetMaintenanceData;
use App\Models\Asset;
use App\Models\AssetMaintenance;
use App\Support\Wib;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Form Pemeliharaan')]
class AssetMaintenanceForm extends RecordForm
{
    protected function config(): array
    {
        return [
            'model' => AssetMaintenance::class,
            'permission' => 'asset::maintenance',
            'title' => 'Pemeliharaan Aset',
            'singular' => 'Pemeliharaan',
            'index_route' => 'app.maintenances.index',
            'sections' => [
                [
                    'title' => 'Data Pemeliharaan',
                    'description' => 'Aset, tanggal, dan jenis perbaikan.',
                    'fields' => [
                        [
                            'key' => 'maintenance_date',
                            'label' => 'Tanggal Pemeliharaan',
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
                            'key' => 'service_type',
                            'label' => 'Jenis Perbaikan',
                            'type' => 'select',
                            'required' => true,
                            'options' => [
                                'Perbaikan Ringan' => 'Perbaikan Ringan',
                                'Perbaikan Sedang' => 'Perbaikan Sedang',
                                'Perbaikan Berat' => 'Perbaikan Berat',
                                'Perawatan Berkala' => 'Perawatan Berkala',
                            ],
                        ],
                        [
                            'key' => 'location_service',
                            'label' => 'Lokasi Service',
                            'type' => 'text',
                            'required' => true,
                            'max' => 255,
                            'placeholder' => 'Contoh: Bengkel ABC',
                        ],
                        [
                            'key' => 'service_cost',
                            'label' => 'Biaya Perbaikan',
                            'type' => 'number',
                            'required' => true,
                            'min' => 0,
                            'default' => 0,
                            'help' => 'Total biaya perbaikan (Rp).',
                        ],
                    ],
                ],
                [
                    'title' => 'Detail & Dokumen',
                    'description' => 'Keterangan kerusakan dan bukti transaksi.',
                    'fields' => [
                        [
                            'key' => 'desc',
                            'label' => 'Deskripsi Kerusakan & Perbaikan',
                            'type' => 'textarea',
                            'rows' => 4,
                            'col_span' => 2,
                        ],
                        [
                            'key' => 'invoice_file',
                            'label' => 'Bukti / Invoice',
                            'type' => 'file',
                            'col_span' => 2,
                            'directory' => 'maintenance',
                            'mimes' => 'pdf,jpg,jpeg,png,webp',
                            'file_max' => 4096,
                            'accept' => '.pdf,image/jpeg,image/png,image/webp',
                            'help' => 'PDF atau gambar, maksimal 4 MB.',
                        ],
                    ],
                ],
            ],
        ];
    }

    protected function persist(array $data): void
    {
        if ($this->recordId !== null) {
            $record = AssetMaintenance::query()->findOrFail($this->recordId);
            $record->fill($data);
            $record->forceFill(['updated_by' => auth()->id()])->save();

            return;
        }

        RecordAssetMaintenanceAction::run(new RecordAssetMaintenanceData(
            assetId: (string) $data['assets_id'],
            maintenanceDate: (string) $data['maintenance_date'],
            serviceType: (string) $data['service_type'],
            locationService: (string) $data['location_service'],
            serviceCost: (float) ($data['service_cost'] ?? 0),
            desc: $data['desc'] ?? null,
            invoiceFile: $data['invoice_file'] ?? null,
            userId: auth()->id(),
        ));
    }
}
