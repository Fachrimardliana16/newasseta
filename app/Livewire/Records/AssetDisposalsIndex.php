<?php

namespace App\Livewire\Records;

use App\Models\AssetDisposal;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Penghapusan Aset')]
class AssetDisposalsIndex extends RecordIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Penghapusan Aset',
            'description' => 'Aset yang dihapus dari inventaris beserta nilai dan prosesnya.',
            'model' => AssetDisposal::class,
            'permission' => 'asset::disposal',
            'with' => ['assetDisposals', 'petugas'],
            'search' => ['disposals_number', 'disposal_reason'],
            'search_placeholder' => 'Cari nomor penghapusan atau alasan…',
            'create_route' => 'app.disposals.create',
            'edit_route' => 'app.disposals.edit',
            'report' => [
                'route' => 'export.asset-disposal',
                'title' => 'Laporan Penghapusan Aset',
                'description' => 'Cetak laporan penghapusan berdasarkan periode dan proses penghapusan.',
                'fields' => [
                    ['name' => 'start_date', 'label' => 'Dari Tanggal', 'type' => 'date'],
                    ['name' => 'end_date', 'label' => 'Sampai Tanggal', 'type' => 'date'],
                    [
                        'name' => 'disposal_process',
                        'label' => 'Proses Penghapusan',
                        'type' => 'select',
                        'placeholder' => 'Semua proses',
                        'options' => [
                            'dimusnahkan' => 'Dimusnahkan',
                            'dijual' => 'Dijual',
                            'dihibahkan' => 'Dihibahkan',
                            'dihapus dari inventaris' => 'Dihapus dari Daftar Inventaris',
                        ],
                        'full' => true,
                    ],
                ],
            ],
            'delete' => true,
            'sort' => 'disposal_date',
            'table_min_width' => 940,
            'mobile_title' => 'assetDisposals.name',
            'mobile_subtitle' => 'assetDisposals.assets_number',
            'asset_key' => 'assets_id',
            'identity' => [
                'label' => 'Aset',
                'title' => 'assetDisposals.name',
                'subtitle' => 'assetDisposals.assets_number',
                'subtitle_format' => 'code',
                'route_key' => 'assets_id',
            ],
            'columns' => [
                ['key' => 'disposal_date', 'label' => 'Tanggal', 'format' => 'date'],
                ['key' => 'disposals_number', 'label' => 'Nomor', 'format' => 'code'],
                ['key' => 'disposal_process', 'label' => 'Proses', 'format' => 'badge'],
                ['key' => 'disposal_value', 'label' => 'Nilai', 'format' => 'money', 'align' => 'right'],
                ['key' => 'petugas.name', 'label' => 'Petugas'],
            ],
        ];
    }
}
