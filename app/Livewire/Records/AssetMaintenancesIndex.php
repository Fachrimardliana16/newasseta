<?php

namespace App\Livewire\Records;

use App\Models\AssetMaintenance;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Pemeliharaan Aset')]
class AssetMaintenancesIndex extends RecordIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Pemeliharaan Aset',
            'description' => 'Riwayat perbaikan, biaya, dan lokasi service aset.',
            'model' => AssetMaintenance::class,
            'permission' => 'asset::maintenance',
            'with' => ['AssetMaintenance'],
            'search' => ['service_type', 'location_service'],
            'search_placeholder' => 'Cari jenis perbaikan atau lokasi service…',
            'create_route' => 'app.maintenances.create',
            'edit_route' => 'app.maintenances.edit',
            'delete' => true,
            'sort' => 'maintenance_date',
            'table_min_width' => 880,
            'mobile_title' => 'AssetMaintenance.name',
            'mobile_subtitle' => 'AssetMaintenance.assets_number',
            'asset_key' => 'assets_id',
            'identity' => [
                'label' => 'Aset',
                'title' => 'AssetMaintenance.name',
                'subtitle' => 'AssetMaintenance.assets_number',
                'subtitle_format' => 'code',
                'route_key' => 'assets_id',
            ],
            'columns' => [
                ['key' => 'maintenance_date', 'label' => 'Tanggal', 'format' => 'date'],
                ['key' => 'service_type', 'label' => 'Jenis', 'format' => 'badge'],
                ['key' => 'location_service', 'label' => 'Lokasi Service'],
                ['key' => 'service_cost', 'label' => 'Biaya', 'format' => 'money', 'align' => 'right'],
            ],
        ];
    }
}
