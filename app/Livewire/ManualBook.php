<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Manual Book')]
class ManualBook extends Component
{
    public function render()
    {
        return view('livewire.manual-book');
    }
}
