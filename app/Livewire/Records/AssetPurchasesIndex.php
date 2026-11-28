<?php

namespace App\Livewire\Records;

use App\Models\AssetRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Pembelian Barang')]
class AssetPurchasesIndex extends RecordIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Pembelian Barang',
            'description' => 'Daftar permintaan, status pembelian, dan pemrosesan menjadi aset.',
            'model' => AssetRequests::class,
            'scope_to_user' => true,
            'permission' => 'asset::purchase',
            'process_route' => 'app.purchases.process',
            'detail_route' => 'app.requests.show',
            'process_allowed_statuses' => ['pending', 'in_progress'],
            'process_requires_approval' => true,
            'with' => ['department', 'requestedBy'],
            'search' => ['document_number', 'desc'],
            'search_scope' => 'searchText',
            'search_placeholder' => 'Cari nomor permintaan atau keterangan…',
            'status_filter_field' => 'purchase_status',
            'status_filter_options' => [
                'pending' => 'Belum Dibeli',
                'in_progress' => 'Dibeli Sebagian',
                'purchased' => 'Sudah Dibeli',
                'cancelled' => 'Dibatalkan',
            ],
            'with_count' => ['purchases'],
            'sort' => 'date',
            'table_min_width' => 1000,
            'mobile_title' => 'document_number',
            'mobile_subtitle' => 'requestedBy.name',
            'identity' => [
                'detail_route' => 'app.requests.show',
                'label' => 'Permintaan',
                'title' => 'document_number',
                'subtitle' => 'requestedBy.name',
                'subtitle_format' => 'text',
            ],
            'columns' => [
                ['key' => 'document_number', 'label' => 'Nomor', 'width' => '140px'],
                ['key' => 'date', 'label' => 'Tanggal', 'format' => 'date', 'width' => '105px'],
                ['key' => 'department.name', 'label' => 'Bagian', 'width' => '160px'],
                ['key' => 'requestedBy.name', 'label' => 'Pemohon'],
                ['key' => 'purchases_count', 'label' => 'Progres', 'format' => 'progress', 'secondary_key' => 'total_quantity'],
                ['key' => 'status_request', 'label' => 'Persetujuan', 'format' => 'approval'],
                [
                    'key' => 'purchase_status',
                    'label' => 'Status',
                    'format' => 'badge',
                    'labels' => [
                        'pending' => 'Belum Dibeli',
                        'in_progress' => 'Dibeli Sebagian',
                        'purchased' => 'Sudah Dibeli',
                        'cancelled' => 'Dibatalkan',
                    ],
                    'width' => '130px',
                ],
            ],
        ];
    }
}
