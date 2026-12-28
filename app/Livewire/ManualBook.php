<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Manual Book')]
class ManualBook extends Component
{
    public const AUDIENCES = [
        'super_admin' => [
            'label' => 'Super Admin',
            'short' => 'Pemilik & pengelola penuh aplikasi',
            'badge' => 'Akses tertinggi',
        ],
        'admin' => [
            'label' => 'Admin',
            'short' => 'Pengelola operasional & data induk',
            'badge' => 'Operasional',
        ],
        'user' => [
            'label' => 'Pengguna Biasa',
            'short' => 'Staff, pelaksana, dan pengguna modul',
            'badge' => 'Sesuai izin',
        ],
    ];

    #[Url]
    public string $audience = '';

    public function mount(): void
    {
        if (! array_key_exists($this->audience, self::AUDIENCES)) {
            $this->audience = $this->defaultAudience();
        }
    }

    public function setAudience(string $audience): void
    {
        if (array_key_exists($audience, self::AUDIENCES)) {
            $this->audience = $audience;
        }
    }

    private function defaultAudience(): string
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            return 'user';
        }

        if ($user->isSuperAdmin()) {
            return 'super_admin';
        }

        if ($user->hasRole('admin')) {
            return 'admin';
        }

        return 'user';
    }

    public function render()
    {
        return view('livewire.manual-book', [
            'audience' => $this->audience,
            'audiences' => self::AUDIENCES,
            'audienceMeta' => self::AUDIENCES[$this->audience] ?? self::AUDIENCES['user'],
        ]);
    }
}
