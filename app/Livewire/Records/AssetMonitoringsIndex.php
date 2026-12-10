<?php

namespace App\Livewire\Records;

use App\Models\AssetMonitoring;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Monitoring Aset')]
class AssetMonitoringsIndex extends RecordIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Monitoring Aset',
            'description' => 'Hasil pemeriksaan kondisi aset dari waktu ke waktu.',
            'model' => AssetMonitoring::class,
            'permission' => 'asset::monitoring',
            'with' => ['assetMonitoring', 'MonitoringoldCondition', 'MonitoringNewCondition', 'user'],
            'search' => ['assets_number', 'name'],
            'search_placeholder' => 'Cari nomor aset atau nama aset…',
            'create_route' => 'app.monitorings.create',
            'scan_route' => 'app.monitorings.scan',
            'edit_route' => 'app.monitorings.edit',
            'delete' => true,
            'sort' => 'monitoring_date',
            'table_min_width' => 860,
            'mobile_title' => 'name',
            'mobile_subtitle' => 'assets_number',
            'asset_key' => 'assets_id',
            'identity' => [
                'label' => 'Aset',
                'title' => 'name',
                'subtitle' => 'assets_number',
                'subtitle_format' => 'code',
                'route_key' => 'assets_id',
            ],
            'columns' => [
                ['key' => 'monitoring_date', 'label' => 'Tanggal', 'format' => 'date'],
                ['key' => 'MonitoringoldCondition.name', 'label' => 'Perubahan Kondisi', 'format' => 'condition_change', 'secondary_key' => 'MonitoringNewCondition.name', 'full_width' => true],
                ['key' => 'user.name', 'label' => 'Oleh'],
                ['key' => 'desc', 'label' => 'Catatan', 'full_width' => true],
            ],
        ];
    }
}
