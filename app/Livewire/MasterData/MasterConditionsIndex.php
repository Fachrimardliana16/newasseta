<?php

namespace App\Livewire\MasterData;

use App\Models\MasterAssetsCondition;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Kondisi Aset')]
class MasterConditionsIndex extends MasterDataIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Kondisi Aset',
            'model' => MasterAssetsCondition::class,
            'permission' => 'master::assets::condition',
            'search' => ['name'],
            'order' => 'name',
            'mobile_title' => 'name',
            'columns' => [
                ['key' => 'name', 'label' => 'Nama'],
                ['key' => 'requires_attention', 'label' => 'Perlu Perhatian', 'format' => 'bool'],
                ['key' => 'desc', 'label' => 'Keterangan'],
            ],
            'fields' => [
                ['key' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                ['key' => 'requires_attention', 'label' => 'Dihitung sebagai kondisi perlu perhatian', 'type' => 'toggle', 'default' => false],
                ['key' => 'desc', 'label' => 'Keterangan', 'type' => 'textarea'],
            ],
        ];
    }
}
