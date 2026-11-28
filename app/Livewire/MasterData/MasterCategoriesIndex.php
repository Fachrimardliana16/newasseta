<?php

namespace App\Livewire\MasterData;

use App\Models\MasterAssetsCategory;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Kategori Aset')]
class MasterCategoriesIndex extends MasterDataIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Kategori Aset',
            'model' => MasterAssetsCategory::class,
            'permission' => 'master::assets::category',
            'search' => ['kode', 'name'],
            'order' => 'name',
            'mobile_title' => 'name',
            'mobile_subtitle' => 'kode',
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
