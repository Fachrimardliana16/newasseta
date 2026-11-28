<?php

namespace App\Livewire\MasterData;

use App\Models\MasterAssetsStatus;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Status Aset')]
class MasterStatusesIndex extends MasterDataIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Status Aset',
            'model' => MasterAssetsStatus::class,
            'permission' => 'master::assets::status',
            'search' => ['name'],
            'order' => 'name',
            'mobile_title' => 'name',
            'columns' => [
                ['key' => 'name', 'label' => 'Nama'],
                ['key' => 'is_active', 'label' => 'Aset Aktif', 'format' => 'bool'],
                ['key' => 'desc', 'label' => 'Keterangan'],
            ],
            'fields' => [
                ['key' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                ['key' => 'is_active', 'label' => 'Dihitung sebagai aset aktif', 'type' => 'toggle', 'default' => false],
                ['key' => 'desc', 'label' => 'Keterangan', 'type' => 'textarea'],
            ],
        ];
    }
}
