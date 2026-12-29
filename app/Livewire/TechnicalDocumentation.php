<?php

namespace App\Livewire;

use App\Models\User;
use App\Support\TechnicalFaq;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Technical Documentation')]
class TechnicalDocumentation extends Component
{
    public function mount(): void
    {
        $user = auth()->user();

        abort_unless($user instanceof User && $user->isSuperAdmin(), 403);
    }

    public function render()
    {
        return view('livewire.technical-documentation', [
            'faqGroups' => TechnicalFaq::groups(),
        ]);
    }
}
