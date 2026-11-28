<?php

namespace App\Livewire\Admin;

use App\Livewire\MasterData\MasterDataIndex;
use App\Models\MasterDepartments;
use App\Models\MasterSubDepartments;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Master Sub Bagian')]
class SubDepartmentsIndex extends MasterDataIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Sub Bagian',
            'model' => MasterSubDepartments::class,
            'permission' => 'master::sub::departments',
            'with' => ['Departments'],
            'search' => ['name'],
            'order' => 'name',
            'mobile_title' => 'name',
            'mobile_subtitle' => 'Departments.name',
            'columns' => [
                ['key' => 'Departments.name', 'label' => 'Bagian'],
                ['key' => 'name', 'label' => 'Nama Sub Bagian'],
            ],
            'fields' => [
                ['key' => 'departments_id', 'label' => 'Bagian', 'type' => 'select', 'required' => true, 'options_model' => MasterDepartments::class, 'options_label' => 'name'],
                ['key' => 'name', 'label' => 'Nama Sub Bagian', 'type' => 'text', 'required' => true, 'max' => 36],
            ],
        ];
    }
}
