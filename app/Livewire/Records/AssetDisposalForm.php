<?php

namespace App\Livewire\Records;

use App\Actions\RecordAssetDisposalAction;
use App\Data\RecordAssetDisposalData;
use App\Models\Asset;
use App\Models\AssetDisposal;
use App\Models\Employee;
use App\Support\MasterOptions;
use App\Support\Wib;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Form Penghapusan')]
class AssetDisposalForm extends RecordForm
{
    protected function config(): array
    {
        return [
            'model' => AssetDisposal::class,
            'permission' => 'asset::disposal',
            'title' => 'Penghapusan Aset',
            'singular' => 'Penghapusan',
            'index_route' => 'app.disposals.index',
            'sections' => [
                [
                    'title' => 'Informasi Penghapusan',
                    'description' => 'Nomor dan tanggal dokumen penghapusan.',
                    'fields' => [
                        [
                            'key' => 'disposals_number',
                            'label' => 'Nomor Penghapusan',
                            'type' => 'text',
                            'required' => true,
                            'max' => 255,
                            'default' => fn () => 'DSP-'.now()->format('YmdHis'),
                        ],
                        [
                            'key' => 'disposal_date',
                            'label' => 'Tanggal Penghapusan',
                            'type' => 'date',
                            'required' => true,
                            'default' => fn () => Wib::now()->toDateString(),
                        ],
                    ],
                ],
                [
                    'title' => 'Aset & Nilai',
                    'description' => 'Penghapusan akan mengubah status aset menjadi Inactive.',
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
                            'key' => 'book_value',
                            'label' => 'Nilai Buku',
                            'type' => 'number',
                            'required' => true,
                            'min' => 0,
                            'default' => 0,
                        ],
                        [
                            'key' => 'disposal_value',
                            'label' => 'Nilai Penghapusan / Penjualan',
                            'type' => 'number',
                            'required' => true,
                            'min' => 0,
                            'default' => 0,
                        ],
                        [
                            'key' => 'disposal_reason',
                            'label' => 'Alasan Penghapusan',
                            'type' => 'textarea',
                            'required' => true,
                            'rows' => 3,
                            'col_span' => 2,
                        ],
                        [
                            'key' => 'disposal_process',
                            'label' => 'Proses Penghapusan',
                            'type' => 'select',
                            'required' => true,
                            'options' => [
                                'dimusnahkan' => 'Dimusnahkan',
                                'dijual' => 'Dijual',
                                'dihibahkan' => 'Dihibahkan',
                                'dihapus dari inventaris' => 'Dihapus dari Daftar Inventaris',
                            ],
                        ],
                    ],
                ],
                [
                    'title' => 'Persetujuan',
                    'description' => 'Petugas dan pejabat yang menyetujui penghapusan.',
                    'fields' => [
                        [
                            'key' => 'petugas_id',
                            'label' => 'Petugas',
                            'type' => 'select',
                            'required' => true,
                            'exists' => ['employees', 'id'],
                            'options' => fn () => MasterOptions::employees()->pluck('name', 'id')->all(),
                        ],
                        [
                            'key' => 'kepala_sub_bagian_id',
                            'label' => 'Kepala Sub Bagian Kerumahtanggaan',
                            'type' => 'select',
                            'required' => true,
                            'exists' => ['employees', 'id'],
                            'options' => fn () => MasterOptions::employees()
                                ->filter(fn ($employee) => $employee instanceof Employee && str_contains((string) $employee->position?->name, 'Kepala Sub Bagian'))
                                ->pluck('name', 'id')
                                ->all(),
                        ],
                        [
                            'key' => 'direktur_id',
                            'label' => 'Direktur',
                            'type' => 'select',
                            'required' => true,
                            'exists' => ['employees', 'id'],
                            'options' => fn () => MasterOptions::employees()
                                ->filter(fn ($employee) => $employee instanceof Employee && (str_contains((string) $employee->position?->name, 'Direksi')
                                    || str_contains((string) $employee->position?->name, 'Direktur')))
                                ->pluck('name', 'id')
                                ->all(),
                        ],
                        [
                            'key' => 'disposal_notes',
                            'label' => 'Catatan Penghapusan',
                            'type' => 'textarea',
                            'rows' => 2,
                            'col_span' => 2,
                        ],
                        [
                            'key' => 'docs',
                            'label' => 'Dokumen Pendukung',
                            'type' => 'file',
                            'col_span' => 2,
                            'directory' => 'disposals',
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

    protected function onFieldUpdated(string $key, mixed $value): void
    {
        if ($key === 'assets_id') {
            $asset = $value ? Asset::find($value) : null;
            $this->form['book_value'] = $asset?->book_value ?? 0;
        }
    }

    protected function persist(array $data): void
    {
        if ($this->recordId !== null) {
            $record = AssetDisposal::query()->findOrFail($this->recordId);
            $record->fill($data);
            $record->forceFill(['updated_by' => auth()->id()])->save();

            return;
        }

        RecordAssetDisposalAction::run(new RecordAssetDisposalData(
            assetId: (string) $data['assets_id'],
            disposalsNumber: (string) $data['disposals_number'],
            disposalDate: (string) $data['disposal_date'],
            bookValue: (float) ($data['book_value'] ?? 0),
            disposalValue: (float) ($data['disposal_value'] ?? 0),
            disposalReason: (string) $data['disposal_reason'],
            disposalProcess: (string) $data['disposal_process'],
            petugasId: $data['petugas_id'] ?? null,
            kepalaSubBagianId: $data['kepala_sub_bagian_id'] ?? null,
            direkturId: $data['direktur_id'] ?? null,
            disposalNotes: $data['disposal_notes'] ?? null,
            docs: $data['docs'] ?? null,
            userId: auth()->id(),
        ));
    }
}
