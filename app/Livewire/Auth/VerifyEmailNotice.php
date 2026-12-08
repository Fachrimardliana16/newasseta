<?php

namespace App\Livewire\Auth;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Menunggu Verifikasi — Asseta')]
class VerifyEmailNotice extends Component
{
    public function render()
    {
        return view('livewire.auth.verify-email-notice');
    }
}
