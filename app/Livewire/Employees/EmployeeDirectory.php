<?php

namespace App\Livewire\Employees;

use App\Livewire\Admin\EmployeesIndex;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Data Pegawai')]
class EmployeeDirectory extends EmployeesIndex
{
    public function mount(): void
    {
        parent::mount();

        $this->readOnly = true;
    }
}
