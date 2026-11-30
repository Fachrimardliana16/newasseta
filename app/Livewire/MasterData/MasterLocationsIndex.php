<?php

namespace App\Livewire\MasterData;

use App\Models\MasterAssetsLocation;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Lokasi Aset')]
class MasterLocationsIndex extends MasterDataIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Lokasi Aset',
            'model' => MasterAssetsLocation::class,
            'permission' => 'master::assets::location',
            'search' => ['kode', 'name'],
            'order' => 'name',
            'mobile_title' => 'name',
            'mobile_subtitle' => 'kode',
            'inventory_filter' => 'location',
            'columns' => [
                ['key' => 'kode', 'label' => 'Kode'],
                ['key' => 'name', 'label' => 'Nama'],
                ['key' => 'desc', 'label' => 'Keterangan'],
            ],
            'fields' => [
                ['key' => 'kode', 'label' => 'Kode', 'type' => 'text', 'required' => true, 'max' => 4],
                ['key' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                ['key' => 'desc', 'label' => 'Keterangan', 'type' => 'textarea'],
            ],
        ];
    }
}
