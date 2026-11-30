<?php

namespace App\Livewire\MasterData;

use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsSubLocation;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Sub Lokasi Aset')]
class MasterSubLocationsIndex extends MasterDataIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Sub Lokasi Aset',
            'model' => MasterAssetsSubLocation::class,
            'permission' => 'master::assets::sub::location',
            'with' => ['Locations'],
            'search' => ['name'],
            'order' => 'name',
            'mobile_title' => 'name',
            'mobile_subtitle' => 'Locations.name',
            'inventory_filter' => 'sub_location',
            'columns' => [
                ['key' => 'name', 'label' => 'Nama'],
                ['key' => 'Locations.name', 'label' => 'Lokasi'],
            ],
            'fields' => [
                ['key' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                [
                    'key' => 'location_id',
                    'label' => 'Lokasi',
                    'type' => 'select',
                    'required' => true,
                    'options_model' => MasterAssetsLocation::class,
                    'options_label' => 'name',
                ],
            ],
        ];
    }
}
