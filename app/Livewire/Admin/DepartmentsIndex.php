<?php

namespace App\Livewire\Admin;

use App\Livewire\MasterData\MasterDataIndex;
use App\Models\MasterDepartments;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Master Bagian')]
class DepartmentsIndex extends MasterDataIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Bagian',
            'model' => MasterDepartments::class,
            'permission' => 'master::departments',
            'search' => ['name'],
            'order' => 'name',
            'mobile_title' => 'name',
            'mobile_subtitle' => 'desc',
            'columns' => [
                ['key' => 'name', 'label' => 'Nama Bagian'],
                ['key' => 'desc', 'label' => 'Keterangan'],
            ],
            'fields' => [
                ['key' => 'name', 'label' => 'Nama Bagian', 'type' => 'text', 'required' => true, 'max' => 255],
                ['key' => 'desc', 'label' => 'Keterangan', 'type' => 'textarea'],
            ],
        ];
    }
}
