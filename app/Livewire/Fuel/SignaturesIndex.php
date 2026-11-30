<?php

namespace App\Livewire\Fuel;

use App\Livewire\MasterData\MasterDataIndex;
use App\Models\FuelSignature;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Tanda Tangan BBM')]
class SignaturesIndex extends MasterDataIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Tanda Tangan BBM',
            'model' => FuelSignature::class,
            'permission' => 'fuel::signature',
            'search' => ['position', 'title', 'name', 'nip'],
            'order' => 'order',
            'mobile_title' => 'name',
            'mobile_subtitle' => 'position',
            'columns' => [
                ['key' => 'order', 'label' => 'Urutan'],
                ['key' => 'position', 'label' => 'Jabatan'],
                ['key' => 'title', 'label' => 'Keterangan'],
                ['key' => 'name', 'label' => 'Nama'],
                ['key' => 'nip', 'label' => 'NIP'],
                ['key' => 'show_stamp', 'label' => 'Stempel', 'format' => 'bool'],
            ],
            'fields' => [
                ['key' => 'order', 'label' => 'Urutan', 'type' => 'number', 'required' => true, 'min' => 0, 'default' => 1],
                ['key' => 'position', 'label' => 'Jabatan', 'type' => 'text', 'required' => true, 'max' => 255],
                ['key' => 'title', 'label' => 'Keterangan', 'type' => 'text', 'required' => true, 'max' => 255],
                ['key' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true, 'max' => 255],
                ['key' => 'nip', 'label' => 'NIP', 'type' => 'text', 'max' => 255],
                ['key' => 'show_stamp', 'label' => 'Tampilkan Stempel', 'type' => 'toggle', 'default' => false],
            ],
        ];
    }
}
