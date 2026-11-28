<?php

namespace App\Livewire\Admin;

use App\Livewire\MasterData\MasterDataIndex;
use App\Models\MasterCabangUnit;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Master Cabang & Unit')]
class CabangUnitsIndex extends MasterDataIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Cabang & Unit',
            'model' => MasterCabangUnit::class,
            'permission' => 'master::cabang::unit',
            'search' => ['kode', 'nama', 'alamat'],
            'order' => 'nama',
            'mobile_title' => 'nama',
            'mobile_subtitle' => 'kode',
            'columns' => [
                ['key' => 'kode', 'label' => 'Kode'],
                ['key' => 'nama', 'label' => 'Nama'],
                ['key' => 'alamat', 'label' => 'Alamat'],
                ['key' => 'keterangan', 'label' => 'Keterangan'],
            ],
            'fields' => [
                ['key' => 'kode', 'label' => 'Kode', 'type' => 'text', 'required' => true, 'max' => 255],
                ['key' => 'nama', 'label' => 'Nama', 'type' => 'text', 'required' => true, 'max' => 255],
                ['key' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea'],
                ['key' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea'],
            ],
        ];
    }
}
