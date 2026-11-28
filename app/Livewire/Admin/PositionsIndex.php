<?php

namespace App\Livewire\Admin;

use App\Livewire\MasterData\MasterDataIndex;
use App\Models\MasterEmployeePosition;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Master Jabatan')]
class PositionsIndex extends MasterDataIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Jabatan',
            'model' => MasterEmployeePosition::class,
            'permission' => 'master::employee::position',
            'search' => ['name', 'desc'],
            'order' => 'name',
            'mobile_title' => 'name',
            'mobile_subtitle' => 'desc',
            'columns' => [
                ['key' => 'name', 'label' => 'Nama Jabatan'],
                ['key' => 'desc', 'label' => 'Keterangan'],
            ],
            'fields' => [
                ['key' => 'name', 'label' => 'Nama Jabatan', 'type' => 'text', 'required' => true, 'max' => 255],
                ['key' => 'desc', 'label' => 'Keterangan', 'type' => 'textarea'],
            ],
        ];
    }
}
