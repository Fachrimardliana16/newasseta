<?php

namespace App\Livewire\Concerns;

trait DispatchesAppNotifications
{
    protected function notify(string $message, string $type = 'success'): void
    {
        $this->dispatch('app-notification', type: $type, message: $message);
    }
}
