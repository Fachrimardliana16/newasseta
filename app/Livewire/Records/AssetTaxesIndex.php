<?php

namespace App\Livewire\Records;

use App\Models\AssetTax;
use App\Support\MasterOptions;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Pajak Aset')]
class AssetTaxesIndex extends RecordIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Pajak Aset',
            'description' => 'Tagihan pajak aset, jatuh tempo, dan status pembayaran.',
            'model' => AssetTax::class,
            'permission' => 'asset::tax',
            'with' => ['asset', 'taxType'],
            'search' => ['notes'],
            'search_placeholder' => 'Cari catatan pajak…',
            'create_route' => 'app.taxes.create',
            'edit_route' => 'app.taxes.edit',
            'pay_route' => 'app.taxes.pay',
            'delete' => true,
            'report' => [
                'route' => 'export.asset-tax',
                'title' => 'Laporan Pembayaran Pajak Aset',
                'description' => 'Cetak laporan pajak berdasarkan tanggal bayar, jenis, tahun, dan status pembayaran.',
                'fields' => [
                    ['name' => 'payment_date_start', 'label' => 'Tanggal Bayar Dari', 'type' => 'date'],
                    ['name' => 'payment_date_end', 'label' => 'Tanggal Bayar Sampai', 'type' => 'date'],
                    [
                        'name' => 'tax_type_id',
                        'label' => 'Jenis Pajak',
                        'type' => 'select',
                        'placeholder' => 'Semua jenis pajak',
                        'options' => MasterOptions::taxTypes()->pluck('name', 'id')->all(),
                    ],
                    [
                        'name' => 'tax_year',
                        'label' => 'Tahun Pajak',
                        'type' => 'select',
                        'placeholder' => 'Semua tahun',
                        'options' => AssetTax::query()
                            ->select('tax_year')
                            ->distinct()
                            ->orderByDesc('tax_year')
                            ->pluck('tax_year', 'tax_year')
                            ->all(),
                    ],
                    [
                        'name' => 'payment_status',
                        'label' => 'Status Pembayaran',
                        'type' => 'select',
                        'placeholder' => 'Semua status',
                        'options' => [
                            'paid' => 'Lunas',
                            'pending' => 'Pending',
                            'overdue' => 'Terlambat',
                            'cancelled' => 'Dibatalkan',
                        ],
                        'full' => true,
                    ],
                ],
            ],
            'sort' => 'due_date',
            'table_min_width' => 940,
            'mobile_title' => 'asset.name',
            'mobile_subtitle' => 'asset.assets_number',
            'asset_key' => 'asset_id',
            'identity' => [
                'label' => 'Aset',
                'title' => 'asset.name',
                'subtitle' => 'asset.assets_number',
                'subtitle_format' => 'code',
                'route_key' => 'asset_id',
            ],
            'columns' => [
                ['key' => 'taxType.name', 'label' => 'Jenis Pajak'],
                ['key' => 'tax_year', 'label' => 'Tahun'],
                ['key' => 'tax_amount', 'label' => 'Nominal', 'format' => 'money_pair', 'secondary_key' => 'penalty_amount', 'secondary_label' => 'Denda', 'align' => 'right'],
                ['key' => 'due_date', 'label' => 'Jatuh Tempo', 'format' => 'date'],
                ['key' => 'payment_status', 'label' => 'Status', 'format' => 'badge'],
            ],
        ];
    }
}
